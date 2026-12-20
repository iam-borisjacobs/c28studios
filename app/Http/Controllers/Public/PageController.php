<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PricingTier;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function services(): View
    {
        $settings = HomeController::resolveSettings();

        try {
            $services = Service::query()->active()->ordered()->get();
        } catch (\Throwable) {
            $services = collect();
        }
        if ($services->isEmpty()) {
            $services = collect(HomeController::defaultServices())->map(fn (array $attrs) => new Service($attrs));
        }

        try {
            $projects = Project::query()->published()->ordered()->get();
        } catch (\Throwable) {
            $projects = collect();
        }

        $codeArtifacts = $projects
            ->flatMap(fn (Project $p) => is_array($p->code_artifacts) ? $p->code_artifacts : [])
            ->unique('title')
            ->values()
            ->all();

        if (empty($codeArtifacts)) {
            $codeArtifacts = HomeController::defaultCodeArtifacts();
        }

        return view('pages.services', [
            'settings' => $settings,
            'services' => $services,
            'codeArtifacts' => $codeArtifacts,
        ]);
    }

    public function blueprint(): View
    {
        return view('pages.blueprint', [
            'settings' => HomeController::resolveSettings(),
            'workflowStages' => HomeController::defaultWorkflowStages(),
        ]);
    }

    public function pricing(): View
    {
        $settings = HomeController::resolveSettings();

        try {
            $sprintTiers = PricingTier::query()
                ->active()
                ->forBillingMode(PricingTier::MODE_SPRINT_FIXED)
                ->ordered()
                ->get();

            $retainerTiers = PricingTier::query()
                ->active()
                ->forBillingMode(PricingTier::MODE_MONTHLY_RETAINER)
                ->ordered()
                ->get();

            $faqs = Faq::query()->active()->ordered()->get();
        } catch (\Throwable) {
            $sprintTiers = collect();
            $retainerTiers = collect();
            $faqs = collect();
        }

        return view('pages.pricing', [
            'settings' => $settings,
            'sprintTiers' => $sprintTiers,
            'retainerTiers' => $retainerTiers,
            'faqs' => $faqs,
        ]);
    }

    public function contact(): View
    {
        $settings = HomeController::resolveSettings();

        try {
            $faqs = Faq::query()->active()->ordered()->limit(3)->get();
        } catch (\Throwable) {
            $faqs = collect();
        }

        return view('pages.contact', [
            'settings' => $settings,
            'faqs' => $faqs,
        ]);
    }
}
