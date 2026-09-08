<?php

namespace App\Filament\Pages;

use App\Models\StoreSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class ManageSettings extends Page
{
    protected static ?string $navigationLabel = 'Paramètres Boutique';
    protected static ?string $title = 'Personnalisation & Paramètres';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?int $navigationSort = 10;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'store_name' => StoreSetting::get('store_name', 'TN Store'),
            'store_tagline' => StoreSetting::get('store_tagline', 'Le N°1 des abonnements et produits high-tech en Tunisie'),
            'primary_color' => StoreSetting::get('primary_color', '#059669'),
            'timezone' => StoreSetting::get('timezone', 'Africa/Tunis'),
            'whatsapp_number' => StoreSetting::get('whatsapp_number', '21629888999'),
            'announcement_bar' => StoreSetting::get('announcement_bar', '🔥 Livraison Express 24h & Activation immédiate des abonnements par WhatsApp !'),
            'shipping_fee' => StoreSetting::get('shipping_fee', '7.00'),
            'seo_meta_title' => StoreSetting::get('seo_meta_title', 'TN Store - Boutique Abonnements & High-Tech en Tunisie'),
            'seo_meta_description' => StoreSetting::get('seo_meta_description', 'Achetez vos comptes Netflix 4K, abonnements Spotify et produits high-tech par D17 ou à la livraison partout en Tunisie.'),
            'seo_keywords' => StoreSetting::get('seo_keywords', 'netflix tunisie, spotify premium d17, abonnement iptv tunisie, g2g tunisie, d17 tunisie'),
            'facebook_pixel_id' => StoreSetting::get('facebook_pixel_id', ''),
            'cloudflare_turnstile_enabled' => (bool) (StoreSetting::get('cloudflare_turnstile_enabled', '1') !== '0'),
            'cloudflare_turnstile_site_key' => StoreSetting::get('cloudflare_turnstile_site_key', config('services.cloudflare.turnstile_key')),
            'cloudflare_turnstile_secret_key' => StoreSetting::get('cloudflare_turnstile_secret_key', config('services.cloudflare.turnstile_secret')),
            'pwa_enabled' => (bool) (StoreSetting::get('pwa_enabled', '1') !== '0'),
            'pwa_name' => StoreSetting::get('pwa_name', StoreSetting::get('store_name', 'Spons Store')),
            'pwa_short_name' => StoreSetting::get('pwa_short_name', 'Spons'),
            'pwa_description' => StoreSetting::get('pwa_description', StoreSetting::get('store_tagline', 'Boutique en ligne en Tunisie')),
            'pwa_theme_color' => StoreSetting::get('pwa_theme_color', StoreSetting::get('primary_color', '#059669')),
            'pwa_background_color' => StoreSetting::get('pwa_background_color', '#ffffff'),
            'pwa_icon' => StoreSetting::get('pwa_icon', ''),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Couleur & Identité Visuelle (Thème)')
                    ->description('Personnalisez les couleurs d\'accentuation des boutons, bannières et éléments interactifs de la boutique.')
                    ->icon('heroicon-o-swatch')
                    ->schema([
                        Grid::make(2)->schema([
                            ColorPicker::make('primary_color')
                                ->label('Couleur Principale du Thème')
                                ->helperText('Exemples populaires : #059669 (Émeraude), #2563eb (Bleu Royal), #7c3aed (Violet), #dc2626 (Rouge), #d97706 (Orange).')
                                ->required(),
                        ]),
                    ]),

                Section::make('Informations Générales de la Boutique')
                    ->description('Coordonnées, nom commercial et paramètres de livraison.')
                    ->icon('heroicon-o-building-storefront')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('store_name')
                                ->label('Nom de la Boutique')
                                ->placeholder('Ex: TN Store')
                                ->required(),

                            TextInput::make('whatsapp_number')
                                ->label('Numéro WhatsApp Officiel (International)')
                                ->tel()
                                ->placeholder('Ex: 21629888999')
                                ->helperText('Format sans espaces ni symboles. Utilisé pour le bouton de contact 1-clic.')
                                ->required(),
                        ]),

                        TextInput::make('store_tagline')
                            ->label('Slogan ou Description Courte')
                            ->placeholder('Ex: Le N°1 des abonnements et produits high-tech en Tunisie'),

                        Grid::make(3)->schema([
                            TextInput::make('announcement_bar')
                                ->label('Bandeau d\'Annonce Supérieur (Promotion)')
                                ->placeholder('Ex: 🔥 Livraison Express 24h & Activation immédiate par WhatsApp !')
                                ->columnSpan(2),

                            TextInput::make('shipping_fee')
                                ->label('Frais de Livraison Physiques (DT)')
                                ->numeric()
                                ->suffix('DT')
                                ->required(),
                        ]),

                        Select::make('timezone')
                            ->label('Fuseau Horaire de la Boutique (Timezone)')
                            ->options([
                                'Africa/Tunis' => '🇹🇳 Tunisie (Africa/Tunis - GMT+1)',
                                'Africa/Algiers' => '🇩🇿 Algérie (Africa/Algiers - GMT+1)',
                                'Africa/Casablanca' => '🇲🇦 Maroc (Africa/Casablanca - GMT+1)',
                                'Africa/Tripoli' => '🇱🇾 Libye (Africa/Tripoli - GMT+2)',
                                'Africa/Cairo' => '🇪🇬 Égypte (Africa/Cairo - GMT+2)',
                                'Europe/Paris' => '🇫🇷 France / Paris (Europe/Paris - GMT+1/GMT+2)',
                                'UTC' => '🌐 Temps Universel Coordonné (UTC)',
                            ])
                            ->default('Africa/Tunis')
                            ->searchable()
                            ->helperText('Définit l\'heure locale pour les commandes, notifications et logs du site et de l\'admin.')
                            ->required(),
                    ]),

                Section::make('Sécurité & Protection Cloudflare Turnstile (Captcha)')
                    ->description('Protégez vos formulaires de commande et de connexion contre les robots et le spam.')
                    ->icon('heroicon-o-shield-check')
                    ->schema([
                        Toggle::make('cloudflare_turnstile_enabled')
                            ->label('Activer la protection Cloudflare Turnstile')
                            ->helperText('Vérification transparente anti-robot sur les formulaires de commande et de connexion.')
                            ->default(true),

                        Grid::make(2)->schema([
                            TextInput::make('cloudflare_turnstile_site_key')
                                ->label('Clé du Site Cloudflare (Site Key)')
                                ->placeholder('Ex: 0x4AAAAAA... ou 1x00000000000000000000AA')
                                ->helperText('Clé publique générée dans le dashboard Cloudflare Turnstile.'),

                            TextInput::make('cloudflare_turnstile_secret_key')
                                ->label('Clé Secrète Cloudflare (Secret Key)')
                                ->password()
                                ->revealable()
                                ->placeholder('Ex: 0x4AAAAAA... ou 1x0000000000000000000000000000000AA')
                                ->helperText('Clé secrète utilisée par le serveur pour valider les tokens.'),
                        ]),
                    ]),

                Section::make('Référencement Google (SEO) & Tracking Facebook Ads')
                    ->description('Optimisez votre visibilité sur les moteurs de recherche et configurez vos balises publicitaires.')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('seo_meta_title')
                                ->label('Titre SEO Principal (Balise Title)')
                                ->placeholder('Ex: TN Store - Abonnements Netflix, Spotify & High-Tech en Tunisie')
                                ->helperText('Titre qui apparaîtra dans les résultats de recherche Google.')
                                ->required(),

                            TextInput::make('facebook_pixel_id')
                                ->label('Identifiant Meta Pixel Facebook')
                                ->placeholder('Ex: 123456789012345')
                                ->helperText('Si renseigné, le script de suivi Pixel officiel est injecté automatiquement.'),
                        ]),

                        Textarea::make('seo_meta_description')
                            ->label('Description SEO (Méta Description pour Google)')
                            ->rows(3)
                            ->placeholder('Description claire pour inciter au clic dans les résultats Google...')
                            ->helperText('Texte affiché sous le titre dans les résultats Google.'),

                        TextInput::make('seo_keywords')
                            ->label('Mots-clés SEO (Keywords)')
                            ->placeholder('netflix tunisie, spotify premium, d17 tunisie, abonnements digitaux'),
                    ]),

                Section::make('Application Mobile Progressive (PWA)')
                    ->description('Activez et personnalisez l\'application web installable sur smartphone (Android / iOS).')
                    ->icon('heroicon-o-device-phone-mobile')
                    ->schema([
                        Toggle::make('pwa_enabled')
                            ->label('Activer l\'Application Mobile (PWA)')
                            ->helperText('Permet aux visiteurs d\'installer le site sous forme d\'application mobile avec icône sur leur écran d\'accueil.')
                            ->default(true),

                        Grid::make(2)->schema([
                            TextInput::make('pwa_name')
                                ->label('Nom Complet de l\'Application')
                                ->placeholder('Ex: Spons Store Tunisie')
                                ->required(),

                            TextInput::make('pwa_short_name')
                                ->label('Nom Court (Sous l\'icône mobile)')
                                ->placeholder('Ex: Spons Store')
                                ->maxLength(20)
                                ->required(),
                        ]),

                        Textarea::make('pwa_description')
                            ->label('Description de l\'Application (PWA)')
                            ->placeholder('Ex: Achetez vos abonnements et produits au meilleur prix en Tunisie.')
                            ->rows(2),

                        Grid::make(2)->schema([
                            ColorPicker::make('pwa_theme_color')
                                ->label('Couleur de la Barre de Navigation (Theme Color)')
                                ->helperText('Couleur du bandeau supérieur sur les smartphones.')
                                ->default('#059669'),

                            ColorPicker::make('pwa_background_color')
                                ->label('Couleur de l\'Écran de Démarrage (Splash Screen)')
                                ->helperText('Couleur de fond lors du lancement de l\'application.')
                                ->default('#ffffff'),
                        ]),

                        FileUpload::make('pwa_icon')
                            ->label('Icône de l\'Application (Écran d\'accueil)')
                            ->disk('public')
                            ->directory('pwa')
                            ->image()
                            ->maxSize(2048)
                            ->helperText('Image carrée (512x512 PNG/WebP recommandé). Si non renseignée, l\'icône officielle par défaut est utilisée.'),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label('Enregistrer tous les Paramètres')
                        ->icon('heroicon-o-check-circle')
                        ->submit('save')
                        ->keyBindings(['mod+s'])
                        ->size('lg'),
                ])
                ->alignment(Alignment::End)
                ->key('form-actions'),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            if (is_bool($value)) {
                StoreSetting::set($key, $value ? '1' : '0');
            } elseif (is_array($value)) {
                $first = reset($value);
                StoreSetting::set($key, is_string($first) ? $first : '');
            } else {
                StoreSetting::set($key, $value ?? '');
            }
        }

        // Apply timezone immediately
        if (!empty($state['timezone'])) {
            date_default_timezone_set($state['timezone']);
            config(['app.timezone' => $state['timezone']]);
        }

        Notification::make()
            ->title('Paramètres, PWA & Fuseau Horaire enregistrés !')
            ->body('La couleur du thème, la PWA, le Captcha Cloudflare, le fuseau horaire et les textes sont à jour.')
            ->success()
            ->send();
    }
}
