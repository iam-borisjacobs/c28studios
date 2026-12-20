<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\InquiryResource;
use App\Models\Inquiry;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestInquiriesWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Consultation & Mentorship Inquiries';

    public function table(Table $table): Table
    {
        return $table
            ->query(Inquiry::query()->latest()->limit(8))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Inquiry::STATUSES[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        Inquiry::STATUS_NEW => 'success',
                        Inquiry::STATUS_IN_REVIEW => 'warning',
                        Inquiry::STATUS_RESPONDED => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('name')
                    ->label('Prospect')
                    ->weight('bold')
                    ->description(fn (Inquiry $record): string => trim(implode(' · ', array_filter([$record->email, $record->company])))),

                Tables\Columns\TextColumn::make('service_interest')
                    ->label('Requested Help')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('message')
                    ->label('Problem Summary')
                    ->limit(70)
                    ->wrap(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Received')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('review')
                    ->label('Review')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Inquiry $record): string => InquiryResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateHeading('No inquiries logged yet')
            ->emptyStateDescription('New submissions from /contact, the consultation modal, and /mentorship will appear here automatically.');
    }
}
