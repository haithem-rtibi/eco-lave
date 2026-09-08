<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations Principales')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('type')
                                ->label('Type de Produit')
                                ->options([
                                    'physical' => '📦 Produit Physique (Livraison par colis)',
                                    'digital_subscription' => '⚡ Digital / Abonnement (Netflix, Spotify, Clé G2G)',
                                ])
                                ->required()
                                ->default('physical')
                                ->live(),

                            TextInput::make('badge')
                                ->label('Badge Promo (Optionnel)')
                                ->placeholder('Ex: Promo -30%, Best Seller'),

                            Select::make('is_featured')
                                ->label('Mise en avant')
                                ->options([
                                    1 => 'Oui, afficher en tête',
                                    0 => 'Non',
                                ])
                                ->default(1),
                        ]),

                        Grid::make(2)->schema([
                            Select::make('category_id')
                                ->label('Catégorie Principale')
                                ->options(fn () => \App\Models\Category::whereNull('parent_id')->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn (callable $set) => $set('subcategory_id', null))
                                ->nullable(),

                            Select::make('subcategory_id')
                                ->label('Sous-catégorie (Optionnelle)')
                                ->options(function (callable $get) {
                                    $categoryId = $get('category_id');
                                    if (! $categoryId) {
                                        return [];
                                    }
                                    return \App\Models\Category::where('parent_id', $categoryId)->pluck('name', 'id');
                                })
                                ->searchable()
                                ->preload()
                                ->disabled(fn (callable $get) => empty($get('category_id')))
                                ->nullable(),
                        ]),

                        TextInput::make('title')
                            ->label('Titre du Produit / Abonnement')
                            ->placeholder('Ex: Compte Netflix 4K UHD 1 Mois ou Montre Connectée Ultra')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->label('Lien URL (Automatique)')
                            ->helperText('Ce lien sera utilisé pour vos publicités Facebook : /p/{lien}')
                            ->required(),

                        Grid::make(2)->schema([
                            TextInput::make('price')
                                ->label('Prix de vente (DT)')
                                ->numeric()
                                ->required()
                                ->suffix('DT'),

                            TextInput::make('compare_price')
                                ->label('Ancien Prix barré (DT) - Pour afficher une réduction')
                                ->numeric()
                                ->suffix('DT'),
                        ]),
                    ]),

                Section::make('Image & Argumentaire de Vente')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Image Principale du Produit')
                            ->disk('public')
                            ->directory('products')
                            ->image()
                            ->imageEditor()
                            ->helperText('Téléversez une image carrée ou rectangulaire de bonne qualité.'),

                        TagsInput::make('features')
                            ->label('Points Forts / Garanties (Affichent des coches vertes)')
                            ->placeholder('Ajouter un avantage et appuyer sur Entrée')
                            ->helperText('Ex: Profil Privé avec PIN, Garantie 30 Jours, Livraison 15 minutes'),

                        Textarea::make('short_description')
                            ->label('Description Courte (Accroche publicitaire)')
                            ->rows(2),

                        Textarea::make('description')
                            ->label('Description Détaillée & Spécifications')
                            ->rows(5),
                    ]),

                Section::make('Champs Personnalisés Requis du Client (Dynamic Custom Fields)')
                    ->description('Définissez les informations que le client doit obligatoirement ou facultativement renseigner lors de la commande (ex: Player ID, Région, Email compte).')
                    ->schema([
                        Repeater::make('custom_fields')
                            ->label('Champs du formulaire de commande')
                            ->schema([
                                TextInput::make('key')
                                    ->label('Clé technique (sans espaces)')
                                    ->placeholder('ex: player_id')
                                    ->required(),
                                TextInput::make('label')
                                    ->label('Libellé affiché au client')
                                    ->placeholder('ex: Identifiant Joueur / ID')
                                    ->required(),
                                Select::make('type')
                                    ->label('Type de champ')
                                    ->options([
                                        'text' => 'Texte court',
                                        'number' => 'Nombre',
                                        'textarea' => 'Texte long',
                                        'select' => 'Liste déroulante',
                                    ])
                                    ->default('text')
                                    ->required(),
                                TextInput::make('options')
                                    ->label('Options pour liste déroulante (séparées par une virgule)')
                                    ->placeholder('Europe, Amérique, Asie'),
                                TextInput::make('placeholder')
                                    ->label('Indication / Placeholder')
                                    ->placeholder('ex: Entrez votre ID'),
                                Toggle::make('is_required')
                                    ->label('Champ obligatoire')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ]),

                Section::make('Stock & Paramètres de Livraison')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('stock_quantity')
                                ->label('Quantité en Stock')
                                ->numeric()
                                ->required(fn (callable $get) => $get('type') === 'physical')
                                ->nullable(fn (callable $get) => $get('type') !== 'physical')
                                ->helperText(fn (callable $get) => $get('type') === 'physical'
                                    ? 'Obligatoire pour les produits physiques (bloque la commande si stock = 0).'
                                    : 'Optionnel pour les produits digitaux : laissez vide pour un stock illimité.'),

                            TextInput::make('sku')
                                ->label('Code SKU (Optionnel)'),
                        ]),

                        Textarea::make('digital_notes')
                            ->label('Message d\'information client pour le Digital')
                            ->placeholder('Ex: Votre compte vous sera envoyé sur WhatsApp sous 15-30 minutes après vérification du reçu.')
                            ->visible(fn ($get) => $get('type') === 'digital_subscription')
                            ->rows(2),

                        Toggle::make('is_active')
                            ->label('Produit Actif et Visible sur la boutique')
                            ->default(true),
                    ]),
            ]);
    }
}
