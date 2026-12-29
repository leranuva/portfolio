<?php

namespace App\Http\Controllers;

use App\Models\ProjectDemo;
use App\Models\User;
use App\Services\ProjectDemoPresentation;
use Filament\Facades\Filament;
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

        return $this->serveMedia($demo, $slot);
    }

    public function preview(Request $request, int $demo, string $slot): BinaryFileResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);

        return $this->serveMedia(ProjectDemo::findOrFail($demo), $slot);
    }

    private function serveMedia(ProjectDemo $demo, string $slot): BinaryFileResponse
    {
        $path = ProjectDemoPresentation::mediaPath($demo, $slot);
        $mime = ProjectDemoPresentation::imageMime($path);
        abort_unless($mime, 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
