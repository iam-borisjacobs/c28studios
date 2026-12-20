<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static ?string $navigationGroup = 'Engineering Content';

    protected static ?string $navigationLabel = 'Client Testimonials';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        try {
            $count = Testimonial::query()->published()->verified()->count();

            return $count > 0 ? (string) $count : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Verified Client Feedback (Zero Fabrication Policy)')
                    ->description('Only add genuine, permission-approved quotes from real clients. A testimonial only appears publicly when both Verified and Published are enabled.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('author_name')
                            ->label('Client Name')
                            ->required()
                            ->maxLength(120),

                        TextInput::make('author_role')
                            ->label('Role / Title')
                            ->placeholder('e.g. Founder, Operations Director')
                            ->maxLength(120),

                        TextInput::make('company')
                            ->label('Company / Organization')
                            ->placeholder('e.g. Thrive Infrastructure Limited')
                            ->maxLength(150),

                        Select::make('project_id')
                            ->label('Related Client Case Study (Optional)')
                            ->relationship('project', 'title')
                            ->searchable()
                            ->preload(),

                        Textarea::make('quote')
                            ->label('Client Quote')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Toggle::make('is_verified')
                            ->label('Verified Real Client Quote (Permission Approved)')
                            ->default(false),

                        Toggle::make('is_published')
                            ->label('Published on Public Site')
                            ->default(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('author_name')
                    ->label('Client')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('company')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('quote')
                    ->limit(65)
                    ->wrap(),

                IconColumn::make('is_verified')
                    ->label('Verified')
                    ->boolean(),

                ToggleColumn::make('is_published')
                    ->label('Published'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
