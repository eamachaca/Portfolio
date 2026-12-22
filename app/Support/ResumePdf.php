<?php

namespace App\Support;

use App\Models\Experience;
use App\Models\Skill;
use App\Models\Study;
use App\Models\User;
use Carbon\CarbonInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Builds the downloadable resume of an owner in one locale, from the same
 * content the site shows plus `users.resume_settings`.
 */
class ResumePdf
{
    /** Technologies listed next to the dates before trimming with "…". */
    private const HEADLINE_TECH = 4;

    /** Locales outside Helvetica's Latin-1 range; DejaVu ships with dompdf. */
    private const UNICODE_LOCALES = ['ru'];

    public function __construct(private User $user, private string $locale) {}

    public static function isEnabled(?User $user): bool
    {
        return $user !== null && (bool) data_get($user->resume_settings, 'enabled', true);
    }

    /**
     * Never falls back to another locale: a visitor reading Spanish must not
     * get the English file.
     */
    public static function uploadedPath(User $user, string $locale): ?string
    {
        return ($user->getTranslations('resume')[$locale] ?? null) ?: null;
    }

    public static function buttonLabel(?User $user, string $locale): string
    {
        return data_get($user?->resume_settings, "content.{$locale}.button_label")
            ?: __('Download Resume', [], $locale);
    }

    public static function filename(User $user, string $locale): string
    {
        return Str::slug($user->name).'-'.Str::slug(__('Resume', [], $locale)).'-'.$locale.'.pdf';
    }

    public function output(): string
    {
        $fontCache = storage_path('framework/cache/dompdf');
        File::ensureDirectoryExists($fontCache);

        $options = new Options;
        $options->setFontCache($fontCache);
        $options->setTempDir($fontCache);
        $options->setIsRemoteEnabled(false);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('letter');
        $dompdf->loadHtml($this->html(), 'UTF-8');
        $dompdf->render();
        $dompdf->addInfo('Title', $this->fullName().' - '.__('Resume', [], $this->locale));
        $dompdf->addInfo('Author', $this->fullName());

        return $dompdf->output();
    }

    public function html(): string
    {
        return view('pdf.resume', $this->data())->render();
    }

    /** @return array<string, mixed> */
    private function data(): array
    {
        $settings = $this->user->resume_settings ?? [];
        $content = $settings['content'][$this->locale] ?? [];
        $phone = trim((string) ($settings['phone'] ?? ''));

        return [
            'locale' => $this->locale,
            'font' => in_array($this->locale, self::UNICODE_LOCALES, true) ? 'DejaVu Sans' : 'Helvetica',
            'fullName' => $this->fullName(),
            'headline' => $this->user->getTranslation('headline', $this->locale),
            'location' => $settings['location'] ?? null,
            'phone' => $phone,
            'phoneDigits' => preg_replace('/\D+/', '', $phone),
            'email' => $this->user->email,
            'links' => $this->user->socialLinks()
                ->whereHas('network', fn ($q) => $q->whereIn('slug', ['linkedin', 'github']))
                ->with('network')
                ->get()
                ->sortByDesc(fn ($link) => $link->network->slug)
                ->values(),
            'summary' => ($content['summary'] ?? null) ?: $this->user->getTranslation('bio', $this->locale),
            'experiences' => Experience::query()
                ->where('owner_id', $this->user->id)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (Experience $e) => $this->experience($e)),
            'skills' => $this->skills($content['skills'] ?? []),
            'studies' => Study::query()
                ->where('owner_id', $this->user->id)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (Study $s) => [
                    'institution' => $s->institution,
                    'location' => $s->location,
                    'line' => collect([
                        $s->getTranslation('title', $this->locale),
                        $s->end_date ? $this->month($s->end_date) : ($s->in_progress ? __('Present', [], $this->locale) : null),
                    ])->filter()->implode(', '),
                ])
                ->unique(),
        ];
    }

    /** @return array<string, mixed> */
    private function experience(Experience $experience): array
    {
        $tech = $experience->tech_stack ?? [];
        $defaultHighlight = implode(', ', array_slice($tech, 0, self::HEADLINE_TECH))
            .(count($tech) > self::HEADLINE_TECH ? '…' : '');

        return [
            'company' => $experience->company,
            'url' => $experience->url,
            'summary' => $experience->getTranslation('summary', $this->locale),
            'tech' => $tech,
            'levels' => collect($experience->levels ?? [])->map(fn (array $level) => [
                'role' => $level['role'] ?? '',
                'range' => $this->range($level),
                'tech' => ($level['tech_highlight'] ?? null) ?: $defaultHighlight,
                'description' => Locales::translate($level['description'] ?? null, $this->locale),
                'highlights' => collect($level['highlights'] ?? [])
                    ->map(fn ($bullet) => Locales::translate($bullet, $this->locale))
                    ->filter()
                    ->all(),
            ])->all(),
        ];
    }

    /**
     * "Level: items" per line in the admin → label/level/items for the view.
     * Without configured skills it uses the ones shown on the site.
     *
     * @return array<int, array{label: string, lines: array<int, array{level: ?string, items: string}>}>
     */
    private function skills(array $groups): array
    {
        if ($groups === []) {
            return Skill::query()
                ->where('owner_id', $this->user->id)
                ->orderBy('sort_order')
                ->get()
                ->groupBy(fn (Skill $s) => $s->category ?? 'Other')
                ->map(fn ($skills, $category) => [
                    'label' => __($category, [], $this->locale),
                    'lines' => [['level' => null, 'items' => $skills->pluck('name')->implode(', ')]],
                ])
                ->values()
                ->all();
        }

        return collect($groups)->map(fn (array $group) => [
            'label' => $group['label'] ?? '',
            'lines' => collect(preg_split('/\R/', $group['lines'] ?? ''))
                ->map(fn (string $line) => trim($line))
                ->filter()
                ->map(function (string $line): array {
                    [$level, $items] = array_pad(explode(':', $line, 2), 2, null);

                    return $items === null
                        ? ['level' => null, 'items' => $line]
                        : ['level' => trim($level), 'items' => trim($items)];
                })
                ->values()
                ->all(),
        ])->all();
    }

    private function range(array $level): string
    {
        $from = ! empty($level['start_date']) ? $this->month(Carbon::parse($level['start_date'])) : null;
        $to = ! empty($level['end_date'])
            ? $this->month(Carbon::parse($level['end_date']))
            : (! empty($level['in_progress']) ? __('Present', [], $this->locale) : null);

        return collect([$from, $to])->filter()->implode(' - ');
    }

    private function month(CarbonInterface $date): string
    {
        return Str::ucfirst(str_replace('.', '', $date->locale($this->locale)->translatedFormat('M Y')));
    }

    private function fullName(): string
    {
        return $this->user->full_name ?: $this->user->name;
    }
}
