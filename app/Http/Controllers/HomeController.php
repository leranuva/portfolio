<?php

namespace App\Http\Controllers;

use App\Models\ProjectDemo;
use App\Services\PortfolioDataService;
use App\Services\PortfolioInquiry;
use App\Services\PublicSubmission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly PortfolioDataService $portfolioData
    ) {}

    public function __invoke(Request $request): View
    {
        $tracking = PublicSubmission::tracking($request->query());
        $request->session()->put($tracking);
        $inquiry = PortfolioInquiry::context($request->session()->getOldInput('inquiry_context', $request->query('inquiry')));

        return view('pages.home', [
            'hero' => $this->portfolioData->getHeroData(),
            'about' => $this->portfolioData->getAboutData(),
            'skillsGrouped' => $this->portfolioData->getSkillsGroupedByCategory(),
            'services' => $this->portfolioData->getServices(),
            'featuredDemos' => ProjectDemo::published()->where('featured', true)->with('project')->displayOrder()->limit(3)->get(),
            'projects' => $this->portfolioData->getProjects(),
            'categories' => $this->portfolioData->getProjectCategories(),
            'blogPosts' => $this->portfolioData->getBlogPosts(),
            'contact' => $this->portfolioData->getContactData(),
            'inquiryContext' => $inquiry,
            'inquiryPrefill' => PortfolioInquiry::prefill($inquiry),
            'contactTracking' => PublicSubmission::tracking($request->session()->only(PublicSubmission::TRACKING_FIELDS)),
        ]);
    }
}
