<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ResumePdf;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ResumeController extends Controller
{
    /**
     * Resume in the visitor's locale: the PDF uploaded for that locale if
     * there is one, otherwise generated from the portfolio content.
     */
    public function download(): Response
    {
        $user = User::query()->firstOrFail();
        abort_unless(ResumePdf::isEnabled($user), 404);

        $locale = app()->getLocale();
        $filename = ResumePdf::filename($user, $locale);
        $uploaded = ResumePdf::uploadedPath($user, $locale);

        if ($uploaded && Storage::disk('public')->exists($uploaded)) {
            return Storage::disk('public')->download($uploaded, $filename);
        }

        return response((new ResumePdf($user, $locale))->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
