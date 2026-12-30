<?php

namespace App\Http\Controllers;

use App\Models\ProjectDemo;
use App\Models\User;
use App\Services\ProjectDemoMedia;
use App\Services\ProjectDemoPresentation;
use App\Services\ProjectDemoSeo;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ProjectDemoController extends Controller
{
    public function index(Request $request, ProjectDemoSeo $seo): View
    {
        $type = $request->query('type');
        $type = in_array($type, ProjectDemo::TYPES, true) ? $type : null;
        $demos = ProjectDemo::published()->with('project')->displayOrder()
            ->when($type, fn ($query) => $query->where('type', $type))
            ->paginate(12)->appends($type ? ['type' => $type] : []);

        return view('demos.index', ['demos' => $demos, 'type' => $type, 'seo' => $seo->catalogue($demos, $type)]);
    }

    public function show(int $demo, ProjectDemoPresentation $presentation, ProjectDemoSeo $seo): View
    {
        $demo = ProjectDemo::published()->with('project')->findOrFail($demo);

        $detail = $presentation->detail($demo);

        return view('demos.show', ['demo' => $demo, 'detail' => $detail, 'seo' => $seo->detail($demo, $detail['image'])]);
    }

    public function media(Request $request, int $demo, string $slot, ProjectDemoMedia $media): Response
    {
        $demo = ProjectDemo::published()->findOrFail($demo);

        return $media->serve($demo, $slot, $request->query('width'));
    }

    public function preview(Request $request, int $demo, string $slot, ProjectDemoMedia $media): Response
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);

        return $media->serve(ProjectDemo::findOrFail($demo), $slot);
    }
}
