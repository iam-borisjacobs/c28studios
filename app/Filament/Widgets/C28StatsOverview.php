<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\InquiryResource;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\PricingTierResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\ServiceResource;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\PricingTier;
use App\Models\Project;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class C28StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $activeServices = Service::query()->active()->count();

        $publishedProjects = Project::query()->published()->count();
        $clientProjects = Project::query()
            ->published()
            ->where('work_type', Project::WORK_TYPE_CLIENT_PRODUCTION)
            ->count();
        $studioLabProjects = $publishedProjects - $clientProjects;

        $activePricing = PricingTier::query()->active()->count();
        $sprintTiers = PricingTier::query()
            ->active()
            ->where('billing_mode', PricingTier::MODE_SPRINT_FIXED)
            ->count();
        $retainerTiers = PricingTier::query()
            ->active()
            ->where('billing_mode', PricingTier::MODE_MONTHLY_RETAINER)
            ->count();

        $publishedPosts = Post::query()->published()->count();

        try {
            $unreadInquiries = Inquiry::query()->unread()->count();
            $activePipeline = Inquiry::query()->activePipeline()->count();
        } catch (\Throwable) {
            $unreadInquiries = 0;
            $activePipeline = 0;
        }

        return [
            Stat::make('Unread Inquiries', (string) $unreadInquiries)
                ->description("{$activePipeline} Active in Engineering Pipeline")
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($unreadInquiries > 0 ? 'success' : 'gray')
                ->url(InquiryResource::getUrl('index')),

            Stat::make('Active Services', (string) $activeServices)
                ->description('4-Tier Hierarchy: DevOps -> DevSecOps -> Software -> Web')
                ->descriptionIcon('heroicon-m-server-stack')
                ->color('success')
                ->url(ServiceResource::getUrl('index')),

            Stat::make('Published Projects', (string) $publishedProjects)
                ->description("{$clientProjects} Client Case Studies • {$studioLabProjects} Studio & Lab")
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('info')
                ->url(ProjectResource::getUrl('index')),

            Stat::make('Active Engagement Tiers', (string) $activePricing)
                ->description("{$sprintTiers} Fixed Sprints • {$retainerTiers} Monthly Retainers • {$publishedPosts} Lab Notes")
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('primary')
                ->url(PricingTierResource::getUrl('index')),
        ];
    }
}
