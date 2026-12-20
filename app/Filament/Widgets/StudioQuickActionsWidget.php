<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\StudioIdentity;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\TestimonialResource;
use Filament\Widgets\Widget;

class StudioQuickActionsWidget extends Widget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static string $view = 'filament.widgets.studio-quick-actions';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'actions' => [
                [
                    'title' => 'Brand, Founder & Contact',
                    'description' => 'Update studio name, logos, founder portrait/bio, LinkedIn, and contact info on one clear screen.',
                    'url' => StudioIdentity::getUrl(),
                    'badge' => 'Identity',
                    'external' => false,
                ],
                [
                    'title' => 'Add Case Study or Lab',
                    'description' => 'Publish a Client Case Study (e.g. Thrive Fibre), Engineering Project, or Lab Demonstration.',
                    'url' => ProjectResource::getUrl('create'),
                    'badge' => 'Portfolio',
                    'external' => false,
                ],
                [
                    'title' => 'Add Client Testimonial',
                    'description' => 'Record a verified, permission-approved client quote to display on the homepage & projects page.',
                    'url' => TestimonialResource::getUrl('create'),
                    'badge' => 'Trust',
                    'external' => false,
                ],
                [
                    'title' => 'Publish Lab Note',
                    'description' => 'Write a new DevOps, DevSecOps, or software engineering walkthrough for /insights.',
                    'url' => PostResource::getUrl('create'),
                    'badge' => 'Content',
                    'external' => false,
                ],
                [
                    'title' => 'Open Live Website',
                    'description' => 'Preview your public C28 Studios homepage and verify live CMS edits in a new tab.',
                    'url' => route('home'),
                    'badge' => 'Live ↗',
                    'external' => true,
                ],
            ],
        ];
    }
}
