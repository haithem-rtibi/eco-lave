<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de la Catégorie')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('parent_id')
                                ->label('Catégorie Parente (Sous-catégorie de)')
                                ->helperText('Laissez vide pour créer une catégorie principale')
                                ->options(function (?Category $record) {
                                    return Category::query()
                                        ->whereNull('parent_id')
                                        ->when($record, fn ($query) => $query->where('id', '!=', $record->id))
                                        ->pluck('name', 'id');
                                })
                                ->searchable()
                                ->nullable(),

                            TextInput::make('icon')
                                ->label('Icône (Material Symbol)')
                                ->placeholder('Ex: live_tv, sports_esports, smartphone, bolt')
                                ->helperText('Nom d\'icône Google Material Symbols affichée sur le site'),
                        ]),

                        TextInput::make('name')
                            ->label('Nom de la catégorie')
                            ->placeholder('Ex: Abonnements Streaming ou Accessoires Gaming')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, $operation) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('slug')
                            ->label('Identifiant URL (Slug)')
                            ->helperText('Utilisé dans le lien de la page : /c/{slug}')
                            ->required()
                            ->unique(Category::class, 'slug', ignoreRecord: true),

                        Textarea::make('description')
                            ->label('Description courte')
                            ->placeholder('Présentez les offres de cette catégorie...')
                            ->rows(3),

                        FileUpload::make('image')
                            ->label('Image de bannière / illustration')
                            ->disk('public')
                            ->directory('categories')
                            ->image()
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->maxSize(5120),

                        Grid::make(2)->schema([
                            TextInput::make('sort_order')
                                ->label('Ordre d\'affichage')
                                ->numeric()
                                ->default(0)
                                ->helperText('Plus le chiffre est petit, plus la catégorie s\'affiche en premier'),

                            Toggle::make('is_active')
                                ->label('Active et visible sur le site')
                                ->default(true),
                        ]),
                    ]),

                Section::make('Optimisation SEO (Google & Réseaux Sociaux)')
                    ->collapsed()
                    ->schema([
                        TextInput::make('seo_meta_title')
                            ->label('Meta Titre SEO')
                            ->placeholder('Ex: Acheter Abonnements Streaming pas cher en Tunisie | Spons Store'),

                        Textarea::make('seo_meta_description')
                            ->label('Meta Description SEO')
                            ->placeholder('Découvrez notre catalogue exclusif avec livraison immédiate et paiement D17...')
                            ->rows(2),
                    ]),
            ]);
    }
}
