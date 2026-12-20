<?php

namespace App\Filament\Pages;

use App\Http\Controllers\Public\HomeController;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class StudioIdentity extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-swatch';

    protected static ?string $navigationGroup = 'Site Configuration';

    protected static ?string $navigationLabel = 'Brand, Founder & Contact';

    protected static ?string $title = 'Brand, Founder & Contact Settings';

    protected static ?string $slug = 'studio-identity';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.studio-identity';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = HomeController::resolveSettings();

        $this->form->fill([
            'brand_name' => (string) ($settings['brand.name'] ?? 'C28 STUDIOS'),
            'brand_statement' => (string) ($settings['brand.statement'] ?? ''),
            'brand_logo_top' => filled($settings['brand.logo_top'] ?? null) ? (string) $settings['brand.logo_top'] : null,
            'brand_logo_bottom' => filled($settings['brand.logo_bottom'] ?? null) ? (string) $settings['brand.logo_bottom'] : null,
            'brand_logo_text' => (string) ($settings['brand.logo_text'] ?? 'C28'),
            'theme_mode' => (string) ($settings['theme.mode'] ?? 'dark'),
            'hero_badge' => (string) ($settings['hero.badge'] ?? ''),
            'hero_headline' => (string) ($settings['hero.headline'] ?? ''),
            'hero_subheadline' => (string) ($settings['hero.subheadline'] ?? ''),
            'cta_primary_label' => (string) ($settings['cta.primary_label'] ?? 'Book a Consultation'),
            'founder_name' => (string) ($settings['founder.name'] ?? 'Boris Jacobs'),
            'founder_role' => (string) ($settings['founder.role'] ?? ''),
            'founder_photo' => filled($settings['founder.photo'] ?? null) ? (string) $settings['founder.photo'] : null,
            'founder_bio' => (string) ($settings['founder.bio'] ?? ''),
            'founder_background' => (string) ($settings['founder.background'] ?? ''),
            'founder_github_url' => (string) ($settings['founder.github_url'] ?? ''),
            'founder_linkedin_url' => (string) ($settings['founder.linkedin_url'] ?? ''),
            'contact_email' => (string) ($settings['contact.email'] ?? ''),
            'contact_phone' => (string) ($settings['contact.phone'] ?? ''),
            'contact_website' => (string) ($settings['contact.website'] ?? ''),
            'social_github_url' => (string) ($settings['social.github_url'] ?? ''),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('StudioIdentityTabs')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tabs\Tab::make('Brand & Logos')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Section::make('Studio Name & Theme')
                                    ->description('Controls your business name across the header, footer watermark, browser tab titles, and search/SEO metadata.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('brand_name')
                                            ->label('Studio Business Name')
                                            ->helperText('Shown next to your logo in the header, footer, and page titles (e.g. C28 STUDIOS).')
                                            ->required()
                                            ->maxLength(120),

                                        Select::make('theme_mode')
                                            ->label('Default Website Theme')
                                            ->helperText('Initial theme visitors see before clicking the Dark/White switcher.')
                                            ->options([
                                                'dark' => 'Dark Mode (#181818 Obsidian)',
                                                'light' => 'Light Mode (#FFFFFF Clean)',
                                                'system' => 'Follow Visitor OS Preference',
                                            ])
                                            ->required(),

                                        Textarea::make('brand_statement')
                                            ->label('Core Positioning Statement')
                                            ->helperText('Displayed in the footer description and Google/AI search previews.')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Logo Uploads & Fallback Badge')
                                    ->description('Upload your studio logo once here. The fallback badge text is only shown if no logo image is uploaded.')
                                    ->columns(2)
                                    ->schema([
                                        FileUpload::make('brand_logo_top')
                                            ->label('Top Header Logo (Navbar + Favicon)')
                                            ->helperText('Appears in the top-left of every public page and in this Admin top bar.')
                                            ->image()
                                            ->imagePreviewHeight('80')
                                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                            ->disk('public')
                                            ->directory('branding')
                                            ->maxSize(2048),

                                        FileUpload::make('brand_logo_bottom')
                                            ->label('Footer Logo')
                                            ->helperText('Appears in the bottom-left corner of the site footer.')
                                            ->image()
                                            ->imagePreviewHeight('80')
                                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                            ->disk('public')
                                            ->directory('branding')
                                            ->maxSize(2048),

                                        TextInput::make('brand_logo_text')
                                            ->label('Fallback Logo Badge Text (Only used when no logo image is uploaded)')
                                            ->helperText('Short 2–4 character monogram like "C28" shown inside a green square if the logo image above is empty.')
                                            ->maxLength(30)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tabs\Tab::make('Homepage Hero')
                            ->icon('heroicon-o-bolt')
                            ->schema([
                                Section::make('Homepage Hero Copy & Primary Button')
                                    ->description('These four fields control the very first section visitors see at the top of c28studios.dev.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('hero_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->helperText('Small monospace label directly above the main headline.')
                                            ->required()
                                            ->maxLength(120),

                                        TextInput::make('cta_primary_label')
                                            ->label('Primary Consultation Button Text')
                                            ->helperText('Label on the green CTA button in the header, hero, and bottom bar.')
                                            ->required()
                                            ->maxLength(60),

                                        Textarea::make('hero_headline')
                                            ->label('Main Hero Headline (H1)')
                                            ->helperText('Your flagship statement on the homepage.')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),

                                        Textarea::make('hero_subheadline')
                                            ->label('Supporting Paragraph Below Headline')
                                            ->helperText('Explains who C28 serves and why one connected studio beats hiring separate contractors.')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tabs\Tab::make('Founder & About C28')
                            ->icon('heroicon-o-user-circle')
                            ->schema([
                                Section::make('About C28 Studios (Founder-Led Card on Homepage)')
                                    ->description('Builds real human trust by introducing who leads C28 Studios. Upload your portrait and add your LinkedIn URL here.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('founder_name')
                                            ->label('Founder Full Name')
                                            ->required()
                                            ->maxLength(120),

                                        TextInput::make('founder_role')
                                            ->label('Role / Title')
                                            ->required()
                                            ->maxLength(160),

                                        FileUpload::make('founder_photo')
                                            ->label('Founder Portrait Photo (Optional)')
                                            ->helperText('Upload a clean headshot (PNG/JPG/WebP, max 2MB). Shows initials badge until uploaded.')
                                            ->image()
                                            ->imagePreviewHeight('120')
                                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                            ->disk('public')
                                            ->directory('branding')
                                            ->maxSize(2048)
                                            ->columnSpanFull(),

                                        Textarea::make('founder_bio')
                                            ->label('Primary Studio Introduction')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),

                                        Textarea::make('founder_background')
                                            ->label('Technical Background & Focus')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),

                                        TextInput::make('founder_github_url')
                                            ->label('Founder GitHub Profile URL')
                                            ->url()
                                            ->maxLength(255),

                                        TextInput::make('founder_linkedin_url')
                                            ->label('Founder LinkedIn Profile URL (Optional)')
                                            ->helperText('Leave blank to hide the LinkedIn button until your URL is added.')
                                            ->url()
                                            ->maxLength(255),
                                    ]),
                            ]),

                        Tabs\Tab::make('Contact & Social')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make('Direct Studio Contact Channels')
                                    ->description('Displayed across the footer, /contact page, inquiry confirmations, and AI/SEO discovery manifests.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('contact_email')
                                            ->label('Studio Email Address')
                                            ->email()
                                            ->required()
                                            ->maxLength(190),

                                        TextInput::make('contact_phone')
                                            ->label('Studio Phone Number')
                                            ->required()
                                            ->maxLength(60),

                                        TextInput::make('contact_website')
                                            ->label('Official Website Domain')
                                            ->required()
                                            ->maxLength(190),

                                        TextInput::make('social_github_url')
                                            ->label('Studio GitHub Repository URL')
                                            ->url()
                                            ->maxLength(255),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $textMap = [
            'brand.name' => ['brand_name', 'brand', 'Authoritative studio business name'],
            'brand.statement' => ['brand_statement', 'brand', 'Core brand positioning statement'],
            'brand.logo_text' => ['brand_logo_text', 'brand', 'Short logo badge text shown when no logo image is uploaded'],
            'theme.mode' => ['theme_mode', 'brand', 'Default site theme mode: dark, light, or system'],
            'hero.badge' => ['hero_badge', 'hero', 'Top badge text in the hero section'],
            'hero.headline' => ['hero_headline', 'hero', 'Primary hero H1 headline'],
            'hero.subheadline' => ['hero_subheadline', 'hero', 'Hero supporting paragraph'],
            'cta.primary_label' => ['cta_primary_label', 'cta', 'Primary header and hero call-to-action button label'],
            'founder.name' => ['founder_name', 'founder', 'Founder full name displayed in About C28 Studios'],
            'founder.role' => ['founder_role', 'founder', 'Founder role title displayed in About C28 Studios'],
            'founder.bio' => ['founder_bio', 'founder', 'Primary About C28 Studios founder introduction paragraph'],
            'founder.background' => ['founder_background', 'founder', 'Secondary founder technical background paragraph'],
            'founder.github_url' => ['founder_github_url', 'founder', 'Founder GitHub profile URL'],
            'founder.linkedin_url' => ['founder_linkedin_url', 'founder', 'Founder LinkedIn profile URL'],
            'contact.email' => ['contact_email', 'contact', 'Primary studio inquiry email address'],
            'contact.phone' => ['contact_phone', 'contact', 'Primary studio contact phone number'],
            'contact.website' => ['contact_website', 'contact', 'Official studio website domain'],
            'social.github_url' => ['social_github_url', 'social', 'Official C28 GitHub repository URL'],
        ];

        foreach ($textMap as $key => [$field, $group, $desc]) {
            SiteSetting::setValue($key, (string) ($state[$field] ?? ''), $group, SiteSetting::TYPE_TEXT, $desc);
        }

        $imageMap = [
            'brand.logo_top' => ['brand_logo_top', 'brand', 'Top header logo image'],
            'brand.logo_bottom' => ['brand_logo_bottom', 'brand', 'Bottom footer logo image'],
            'founder.photo' => ['founder_photo', 'founder', 'Optional founder portrait photo'],
        ];

        foreach ($imageMap as $key => [$field, $group, $desc]) {
            $val = $state[$field] ?? '';
            SiteSetting::setValue($key, is_string($val) ? $val : '', $group, SiteSetting::TYPE_IMAGE, $desc);
        }

        Notification::make()
            ->title('Studio identity & settings saved')
            ->body('Your changes are now live on the public website.')
            ->success()
            ->send();
    }
}
