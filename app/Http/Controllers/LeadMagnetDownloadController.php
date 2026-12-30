<?php

namespace App\Http\Controllers;

use App\Services\LeadMagnetResource;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LeadMagnetDownloadController extends Controller
{
    public function __invoke(LeadMagnetResource $resource): BinaryFileResponse
    {
        abort_unless($resource->authorized(), 403);

        return response()->download($resource->path(), 'automation-audit-checklist.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
