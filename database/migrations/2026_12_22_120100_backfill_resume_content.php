<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Production content lives in the database and is never re-seeded, so the
 * initial resume content is loaded here. Only fills gaps: text that was edited
 * in the admin (no exact match) or already translated is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $content = require database_path('data/resume_content.php');
        $owner = DB::table('users')->orderBy('id')->first();

        if (! $owner) {
            return;
        }

        DB::table('users')->where('id', $owner->id)->whereNull('resume_settings')->update([
            'resume_settings' => $this->encode($content['settings']),
        ]);

        foreach (DB::table('experiences')->where('owner_id', $owner->id)->get() as $row) {
            $levels = json_decode($row->levels ?? '[]', true) ?: [];

            foreach ($levels as &$level) {
                $level['description'] = $this->translate($level['description'] ?? null, $content['es']);
                $level['highlights'] = array_map(
                    fn ($bullet) => $this->translate($bullet, $content['es']),
                    $level['highlights'] ?? [],
                );

                $level['tech_highlight'] ??= $content['tech_highlights'][$row->company][$level['role'] ?? ''] ?? null;

                if ($row->company === 'Vehicle Acquisition Network' && empty($level['end_date'])) {
                    $level['end_date'] = '2026-12-01';
                    $level['in_progress'] = false;
                }
            }
            unset($level);

            DB::table('experiences')->where('id', $row->id)->update([
                'summary' => $this->translateColumn($row->summary, $content['es']),
                'levels' => $this->encode($levels),
                'url' => $row->url ?? $content['company_urls'][$row->company] ?? null,
            ]);
        }

        foreach (DB::table('studies')->where('owner_id', $owner->id)->get() as $row) {
            DB::table('studies')->where('id', $row->id)->update([
                'location' => $row->location ?? $content['study_locations'][$row->institution] ?? null,
                'title' => $this->translateColumn($row->title, $content['es']),
                'description' => $this->translateColumn($row->description, $content['es']),
            ]);
        }
    }

    public function down(): void
    {
        // Content backfill: nothing to undo.
    }

    /** Plain strings become {en, es}; maps only get a missing "es". */
    private function translate(mixed $value, array $es): mixed
    {
        if (is_string($value) && $value !== '') {
            $value = ['en' => $value];
        }

        if (is_array($value) && empty($value['es']) && isset($es[$value['en'] ?? ''])) {
            $value['es'] = $es[$value['en']];
        }

        return $value;
    }

    private function translateColumn(?string $json, array $es): ?string
    {
        if ($json === null) {
            return null;
        }

        return $this->encode($this->translate(json_decode($json, true) ?? $json, $es));
    }

    private function encode(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
};
