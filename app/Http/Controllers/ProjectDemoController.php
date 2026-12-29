<?php

namespace App\Http\Controllers;

use App\Models\ProjectDemo;
use App\Services\ProjectDemoPresentation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectDemoController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $type = in_array($type, ProjectDemo::TYPES, true) ? $type : null;
        $demos = ProjectDemo::published()->with('project')->displayOrder()
            ->when($type, fn ($query) => $query->where('type', $type))
            ->paginate(12)->appends($type ? ['type' => $type] : []);

        return view('demos.index', compact('demos', 'type'));
    }

    public function show(int $demo, ProjectDemoPresentation $presentation): View
    {
        $demo = ProjectDemo::published()->with('project')->findOrFail($demo);

        return view('demos.show', ['demo' => $demo, 'detail' => $presentation->detail($demo)]);
    }

    public function media(int $demo, string $slot): BinaryFileResponse
    {
        $demo = ProjectDemo::published()->findOrFail($demo);
        $path = $slot === 'cover' ? $demo->cover : ($demo->screenshots[$slot] ?? null);
        $mime = ProjectDemoPresentation::imageMime($path);
        abort_unless($mime, 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
