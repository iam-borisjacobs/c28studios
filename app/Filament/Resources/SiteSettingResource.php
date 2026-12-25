<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationGroup = 'Site Configuration';

    protected static ?string $navigationLabel = 'All Site Settings';

    protected static ?int $navigationSort = 2;

    /**
     * Plain-English labels and website locations so non-code editing is unmistakable.
     *
     * @return array{label: string, where: string}
     */
    public static function metaForKey(?string $key): array
    {
        $map = [
            'brand.name' => [
                'label' => 'Studio Business Name',
                'where' => 'Appears in the website header, footer watermark, browser tab titles, and SEO schemas.',
            ],
            'brand.statement' => [
                'label' => 'Core Brand Positioning Statement',
                'where' => 'Appears in the footer description, SEO meta descriptions, and /llms.txt.',
            ],
            'brand.logo_top' => [
                'label' => 'Top Header Logo Image',
                'where' => 'Displayed in the sticky navigation bar at the top of every page (and used for the browser tab favicon).',
            ],
            'brand.logo_bottom' => [
                'label' => 'Footer Logo Image',
                'where' => 'Displayed in the bottom-left corner of the site footer.',
            ],
            'brand.logo_text' => [
                'label' => 'Fallback Logo Badge Text',
                'where' => 'ONLY shown inside a small green square if no Header/Footer Logo Image is uploaded. Keep short (e.g. "C28").',
            ],
            'theme.mode' => [
                'label' => 'Default Site Theme Mode',
                'where' => 'Sets initial visitor theme: "dark", "light", or "system" (visitors can still toggle manually).',
            ],
            'hero.badge' => [
                'label' => 'Homepage Hero Top Eyebrow Badge',
                'where' => 'Small mono pill displayed directly above the main homepage H1 headline.',
            ],
            'hero.headline' => [
                'label' => 'Homepage Main Headline (H1)',
                'where' => 'Largest primary headline at the top-left of your homepage.',
            ],
            'hero.subheadline' => [
                'label' => 'Homepage Supporting Paragraph',
                'where' => 'Paragraph directly below the main homepage headline explaining your connected studio model.',
            ],
            'hero.console_tabs' => [
                'label' => 'Interactive Control Plane Console Tabs (JSON)',
                'where' => 'Powers the 4 interactive terminal tabs on the /services page.',
            ],
            'blueprint.steps' => [
                'label' => '10-Step Delivery Blueprint Data (JSON)',
                'where' => 'Powers the interactive 10-step architecture explorer on the /blueprint page.',
            ],
            'scenarios.items' => [
                'label' => 'Founder Bottleneck Scenarios (JSON)',
                'where' => 'Powers the "Real Engineering Problems We Solve" cards on the /services page.',
            ],
            'contact.email' => [
                'label' => 'Studio Contact Email',
                'where' => 'Displayed in the site footer, /contact page, modal confirmation, and /llms.txt.',
            ],
            'contact.phone' => [
                'label' => 'Studio Phone Number',
                'where' => 'Displayed in the site footer, /contact page, and SEO Organization schema.',
            ],
            'contact.website' => [
                'label' => 'Official Website Domain',
                'where' => 'Displayed in the site footer and /contact direct studio channels.',
            ],
            'social.github_url' => [
                'label' => 'Studio GitHub Repository URL',
                'where' => 'Linked from the site footer under Architecture → GitHub Repository.',
            ],
            'social.links' => [
                'label' => 'Studio Social Media Links (Header & Footer)',
                'where' => 'Custom-named social media links with icons displayed in the top navigation bar, mobile drawer, footer, and /contact.',
            ],
            'cta.primary_label' => [
                'label' => 'Primary Consultation Button Label',
                'where' => 'Text on the primary CTA button in the top navbar, hero, and homepage bottom bar.',
            ],
            'founder.name' => [
                'label' => 'Founder Full Name',
                'where' => 'Displayed in the "About C28 Studios" founder section on the homepage.',
            ],
            'founder.role' => [
                'label' => 'Founder Role / Title',
                'where' => 'Shown right beneath your name in the "About C28 Studios" section.',
            ],
            'founder.bio' => [
                'label' => 'About C28 Studios — Primary Intro',
                'where' => 'First paragraph of the founder-led "About C28 Studios" card on the homepage.',
            ],
            'founder.background' => [
                'label' => 'Founder Technical Background',
                'where' => 'Second paragraph describing your software + DevOps background in "About C28 Studios".',
            ],
            'founder.photo' => [
                'label' => 'Founder Portrait Photo',
                'where' => 'Avatar shown in "About C28 Studios" on the homepage (falls back to initials if blank).',
            ],
            'founder.github_url' => [
                'label' => 'Founder GitHub Profile URL',
                'where' => 'Legacy GitHub URL fallback (manage unlimited custom links under Brand, Founder & Contact).',
            ],
            'founder.linkedin_url' => [
                'label' => 'Founder LinkedIn Profile URL',
                'where' => 'Legacy LinkedIn URL fallback (manage unlimited custom links under Brand, Founder & Contact).',
            ],
            'founder.links' => [
                'label' => 'Founder Custom Profile Links & Icons',
                'where' => 'Unlimited custom-named links with per-link icons displayed at the bottom of the "About C28 Studios" card.',
            ],
        ];

        if ($key && isset($map[$key])) {
            return $map[$key];
        }

        return [
            'label' => $key ? Str::headline(str_replace(['.', '_'], ' ', $key)) : 'Custom Site Setting',
            'where' => 'Custom studio configuration value referenced by Blade views or controllers.',
        ];
    }

    public static function groupOptions(): array
    {
        return [
            'brand' => 'Brand & Logos',
            'founder' => 'Founder & About C28',
            'hero' => 'Homepage Hero',
            'contact' => 'Contact Info',
            'social' => 'Social Links',
            'cta' => 'Call to Action',
            'console' => 'Interactive Console (JSON)',
            'blueprint' => '10-Step Blueprint (JSON)',
            'scenarios' => 'Founder Scenarios (JSON)',
            'general' => 'General',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('What This Setting Controls')
                    ->description('Plain-English explanation of where this value appears on c28studios.dev.')
                    ->visible(fn (?SiteSetting $record): bool => $record !== null)
                    ->schema([
                        Placeholder::make('setting_purpose')
                            ->label('')
                            ->content(function (?SiteSetting $record): HtmlString {
                                $meta = self::metaForKey($record?->key);
                                $label = e($meta['label']);
                                $where = e($meta['where']);

                                return new HtmlString(
                                    "<div class=\"space-y-1\">"
                                    . "<div class=\"text-base font-bold text-emerald-600 dark:text-emerald-400\">{$label}</div>"
                                    . "<div class=\"text-sm text-gray-600 dark:text-gray-300\">{$where}</div>"
                                    . "</div>"
                                );
                            }),
                    ]),

                Section::make('Setting Value')
                    ->columns(2)
                    ->schema([
                        Textarea::make('value')
                            ->label(fn (Get $get): string => self::metaForKey($get('key'))['label'] . ' — Current Value')
                            ->helperText(fn (Get $get): string => self::metaForKey($get('key'))['where'])
                            ->rows(4)
                            ->visible(fn (Get $get): bool => ! in_array($get('type'), [SiteSetting::TYPE_JSON, SiteSetting::TYPE_IMAGE], true))
                            ->dehydrated(fn (Get $get): bool => ! in_array($get('type'), [SiteSetting::TYPE_JSON, SiteSetting::TYPE_IMAGE], true))
                            ->columnSpanFull(),

                        FileUpload::make('image_value')
                            ->label(fn (Get $get): string => self::metaForKey($get('key'))['label'] . ' (PNG, JPG, WebP — Max 2MB)')
                            ->helperText(fn (Get $get): string => self::metaForKey($get('key'))['where'])
                            ->image()
                            ->imagePreviewHeight('120')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->disk('public')
                            ->directory('branding')
                            ->maxSize(2048)
                            ->visible(fn (Get $get): bool => $get('type') === SiteSetting::TYPE_IMAGE)
                            ->dehydrated(fn (Get $get): bool => $get('type') === SiteSetting::TYPE_IMAGE)
                            ->columnSpanFull(),

                        Textarea::make('json_value')
                            ->label('Structured JSON Payload (Pretty-Printed JSON)')
                            ->helperText(fn (Get $get): string => self::metaForKey($get('key'))['where'])
                            ->rows(14)
                            ->extraInputAttributes(['class' => 'font-mono text-sm'])
                            ->formatStateUsing(fn (mixed $state): string => is_array($state)
                                ? (string) json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                                : (is_string($state) ? $state : ''))
                            ->dehydrateStateUsing(fn (mixed $state): ?array => is_array($state)
                                ? $state
                                : (filled($state) ? json_decode((string) $state, true) : null))
                            ->rules(['nullable', 'json'])
                            ->visible(fn (Get $get): bool => $get('type') === SiteSetting::TYPE_JSON)
                            ->dehydrated(fn (Get $get): bool => $get('type') === SiteSetting::TYPE_JSON)
                            ->columnSpanFull(),
                    ]),

                Section::make('Technical Metadata')
                    ->description('Usually left unchanged for built-in studio settings.')
                    ->collapsed(fn (?SiteSetting $record): bool => $record !== null)
                    ->columns(2)
                    ->schema([
                        TextInput::make('key')
                            ->label('Setting Key (e.g. hero.headline)')
                            ->required()
                            ->maxLength(120)
                            ->regex('/^[a-zA-Z0-9._\-]+$/')
                            ->unique(ignoreRecord: true)
                            ->extraInputAttributes(['class' => 'font-mono text-sm']),

                        Select::make('group')
                            ->options(self::groupOptions())
                            ->default('general')
                            ->required(),

                        Select::make('type')
                            ->options([
                                SiteSetting::TYPE_TEXT => 'Text / String',
                                SiteSetting::TYPE_BOOLEAN => 'Boolean (1 / 0)',
                                SiteSetting::TYPE_IMAGE => 'Image Upload (Logo / Photo)',
                                SiteSetting::TYPE_JSON => 'Structured JSON Payload',
                            ])
                            ->default(SiteSetting::TYPE_TEXT)
                            ->live()
                            ->required(),

                        TextInput::make('description')
                            ->label('Internal Note / Description')
                            ->maxLength(500),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('group')
            ->defaultPaginationPageOption(25)
            ->defaultGroup(
                Group::make('group')
                    ->label('Section')
                    ->getTitleFromRecordUsing(fn (SiteSetting $record): string => self::groupOptions()[$record->group] ?? Str::headline($record->group))
                    ->collapsible()
            )
            ->columns([
                TextColumn::make('key')
                    ->label('Setting & Purpose')
                    ->searchable(['key', 'description', 'value'])
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => self::metaForKey($state)['label'])
                    ->description(fn (SiteSetting $record): string => $record->key . ' — ' . ($record->description ?: self::metaForKey($record->key)['where']))
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('current_value_preview')
                    ->label('Current Value')
                    ->state(function (SiteSetting $record): string {
                        if ($record->type === SiteSetting::TYPE_JSON) {
                            $count = is_array($record->json_value) ? count($record->json_value) : 0;

                            return "Structured JSON ({$count} " . Str::plural('item', $count) . ')';
                        }

                        if ($record->type === SiteSetting::TYPE_IMAGE) {
                            return filled($record->value)
                                ? 'Uploaded: ' . basename((string) $record->value)
                                : 'No image uploaded yet';
                        }

                        return filled($record->value)
                            ? Str::limit((string) $record->value, 85)
                            : 'Not set yet';
                    })
                    ->color(fn (SiteSetting $record): string => match (true) {
                        $record->type === SiteSetting::TYPE_JSON => 'info',
                        $record->type === SiteSetting::TYPE_IMAGE && filled($record->value) => 'success',
                        filled($record->value) => 'gray',
                        default => 'warning',
                    })
                    ->wrap(),

                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        SiteSetting::TYPE_IMAGE => 'success',
                        SiteSetting::TYPE_JSON => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->options(self::groupOptions()),
                SelectFilter::make('type')
                    ->options([
                        SiteSetting::TYPE_TEXT => 'Text',
                        SiteSetting::TYPE_BOOLEAN => 'Boolean',
                        SiteSetting::TYPE_IMAGE => 'Image',
                        SiteSetting::TYPE_JSON => 'JSON',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit Value'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
