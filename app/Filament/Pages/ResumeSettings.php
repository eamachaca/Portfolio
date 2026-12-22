<?php

namespace App\Filament\Pages;

use App\Filament\Support\LocaleTabs;
use App\Support\Locales;
use App\Support\ResumePdf;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Storage;

class ResumeSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static ?int $navigationSort = -1;

    protected static ?string $slug = 'resume';

    protected string $view = 'filament.pages.resume-settings';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('Resume');
    }

    public function getTitle(): string|Htmlable
    {
        return __('Resume');
    }

    public function mount(): void
    {
        $user = auth()->user();

        $this->form->fill([
            ...['enabled' => true],
            ...($user->resume_settings ?? []),
            'resume' => $user->getTranslations('resume'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make(__('General'))
                    ->description(__('Name, email, headline and links come from Profile; jobs and education from their own sections.'))
                    ->schema([
                        Toggle::make('enabled')
                            ->label(__('Show the download button'))
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->label(__('Phone'))
                            ->maxLength(50)
                            ->helperText(__('Printed in the public PDF, linked to WhatsApp. Leave empty to omit it.')),
                        TextInput::make('location')
                            ->label(__('Location'))
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make(__('Content per language'))
                    ->schema([
                        LocaleTabs::for(fn (string $locale) => [
                            TextInput::make("content.{$locale}.button_label")
                                ->label(__('Button text'))
                                ->maxLength(60)
                                ->placeholder(__('Download Resume', [], $locale)),
                            Textarea::make("content.{$locale}.summary")
                                ->label(__('Summary'))
                                ->rows(4)
                                ->helperText(__('Leave empty to use the bio from Profile.')),
                            Repeater::make("content.{$locale}.skills")
                                ->label(__('Skills'))
                                ->helperText(__('Leave empty to use the skills shown on the site.'))
                                ->defaultItems(0)
                                ->reorderable()
                                ->collapsible()
                                ->addActionLabel(__('Add group'))
                                ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                ->schema([
                                    TextInput::make('label')
                                        ->label(__('Group'))
                                        ->required()
                                        ->maxLength(100),
                                    Textarea::make('lines')
                                        ->label(__('Items'))
                                        ->required()
                                        ->rows(3)
                                        ->helperText(__('One line per level, e.g. "Advanced: Laravel, PHP".')),
                                ]),
                            FileUpload::make("resume.{$locale}")
                                ->label(__('Custom PDF'))
                                ->helperText(__('Optional. If you upload a PDF, it is downloaded in this language instead of the generated one.'))
                                ->disk('public')
                                ->directory('resumes')
                                ->acceptedFileTypes(['application/pdf'])
                                ->maxSize(5120),
                        ], key: 'resume_translations'),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return collect(auth()->user()->active_locales ?: ['en'])
            ->map(fn (string $locale) => Action::make("download_{$locale}")
                ->label(__('Download (:locale)', ['locale' => Locales::label($locale)]))
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->visible(fn (): bool => ResumePdf::isEnabled(auth()->user()))
                ->action(fn () => $this->download($locale)))
            ->all();
    }

    /** Streams the saved resume without touching the admin's locale cookie. */
    public function download(string $locale)
    {
        $user = auth()->user()->refresh();
        $uploaded = ResumePdf::uploadedPath($user, $locale);
        $disk = Storage::disk('public');

        $pdf = $uploaded && $disk->exists($uploaded)
            ? $disk->get($uploaded)
            : (new ResumePdf($user, $locale))->output();

        return response()->streamDownload(
            fn () => print ($pdf),
            ResumePdf::filename($user, $locale),
            ['Content-Type' => 'application/pdf'],
        );
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')->label(__('Save'))->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $uploads = array_filter($data['resume'] ?? []);
        unset($data['resume']);

        $user = auth()->user();

        // Keep content and uploads of locales that are currently inactive.
        $active = $user->active_locales ?: ['en'];
        $user->resume = [
            ...array_diff_key($user->getTranslations('resume'), array_flip($active)),
            ...$uploads,
        ];
        $data['content'] = [
            ...($user->resume_settings['content'] ?? []),
            ...($data['content'] ?? []),
        ];
        $user->resume_settings = $data;
        $user->save();

        Notification::make()->title(__('Resume saved'))->success()->send();
    }
}
