<?php

namespace Tests\Feature;

use App\Filament\Pages\ResumeSettings;
use App\Models\Experience;
use App\Models\User;
use App\Support\ResumePdf;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ResumeDownloadTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->user = User::query()->firstOrFail();
    }

    public function test_generates_a_different_pdf_per_locale(): void
    {
        foreach (['en' => 'eduardo-machaca-resume-en.pdf', 'es' => 'eduardo-machaca-cv-es.pdf'] as $locale => $file) {
            $response = $this->get("/resume?locale={$locale}")->assertOk()->assertDownload($file);
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }

        $en = (new ResumePdf($this->user, 'en'))->html();
        $es = (new ResumePdf($this->user, 'es'))->html();

        $this->assertStringContainsString('Jul 2022 - Dec 2026', $en);
        $this->assertStringContainsString('Jul 2022 - Dic 2026', $es);
        $this->assertStringContainsString('Lenguajes de programación', $es);
        $this->assertStringNotContainsString('Work with scrappers', $es);
    }

    public function test_home_shows_the_resume_button_first_in_each_locale(): void
    {
        if (! view()->exists('themes.reframe.home')) {
            $this->markTestSkipped('The licensed theme is not in the repository.');
        }

        $this->get('/?locale=en')->assertOk()->assertSeeInOrder(['Download Resume', 'Get in touch']);
        $this->get('/?locale=es')->assertOk()->assertSeeInOrder(['Descargar CV', __('Get in touch', [], 'es')]);
    }

    public function test_uploaded_pdf_only_replaces_its_own_locale(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('resumes/es.pdf', '%PDF-custom');
        $this->user->update(['resume' => ['es' => 'resumes/es.pdf']]);

        $this->assertSame('%PDF-custom', $this->get('/resume?locale=es')->streamedContent());
        $this->assertNotSame('%PDF-custom', $this->get('/resume?locale=en')->getContent());
    }

    public function test_disabled_resume_is_not_downloadable(): void
    {
        $this->user->update(['resume_settings' => ['enabled' => false]]);

        $this->get('/resume')->assertNotFound();
    }

    public function test_admin_page_saves_the_settings(): void
    {
        $this->actingAs($this->user);

        Livewire::test(ResumeSettings::class)
            ->fillForm(['phone' => '+591 000', 'content.es.button_label' => 'Bajar CV'])
            ->call('save')
            ->assertHasNoFormErrors();

        $settings = $this->user->refresh()->resume_settings;
        $this->assertSame('+591 000', $settings['phone']);
        $this->assertSame('Bajar CV', $settings['content']['es']['button_label']);
        $this->assertCount(5, $settings['content']['en']['skills']);
    }

    public function test_backfill_closes_van_and_keeps_edited_text(): void
    {
        $van = Experience::query()->where('company', 'Vehicle Acquisition Network')->firstOrFail();
        $levels = $van->levels;
        $levels[0] = [...$levels[0], 'end_date' => null, 'in_progress' => true, 'highlights' => [
            'Work with scrappers, using proxies and improving the infrastructure.',
            ['en' => 'Edited by hand', 'es' => 'Editado a mano'],
        ]];
        $van->update(['levels' => $levels]);

        (require database_path('migrations/2026_12_22_120100_backfill_resume_content.php'))->up();

        $level = $van->refresh()->levels[0];
        $this->assertSame('2026-12-01', $level['end_date']);
        $this->assertFalse($level['in_progress']);
        $this->assertStringStartsWith('Trabajo con scrapers', $level['highlights'][0]['es']);
        $this->assertSame('Editado a mano', $level['highlights'][1]['es']);
    }
}
