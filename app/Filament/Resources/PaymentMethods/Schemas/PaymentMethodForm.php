<?php

namespace App\Filament\Resources\PaymentMethods\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Détails du Mode de Paiement')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('name')
                                ->label('Nom du moyen de paiement')
                                ->placeholder('Ex: D17 (Poste Tunisienne)')
                                ->required(),

                            TextInput::make('code')
                                ->label('Code Unique (Système)')
                                ->placeholder('d17, sobflous, bank_transfer, cod')
                                ->required(),

                            TextInput::make('badge')
                                ->label('Badge visuel (Optionnel)')
                                ->placeholder('Ex: Recommandé 🔥'),
                        ]),

                        TextInput::make('subtitle')
                            ->label('Sous-titre explicatif court')
                            ->placeholder('Ex: Paiement instantané via l\'application mobile D17'),
                    ]),

                Section::make('Coordonnées & Réception de l\'argent')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('account_number')
                                ->label('Numéro de Compte / Téléphone D17 / RIB')
                                ->placeholder('Ex: 29 888 999 ou 08 000 00000000000 00')
                                ->helperText('Le client pourra copier ce numéro en 1 seul clic lors de la commande.'),

                            TextInput::make('account_name')
                                ->label('Nom du titulaire du compte')
                                ->placeholder('Ex: Mohamed Ben Ali'),
                        ]),

                        Textarea::make('instructions')
                            ->label('Instructions affichées au client lors du choix de ce mode')
                            ->placeholder('Ex: Ouvrez D17, envoyez le montant exact au numéro ci-dessus avec votre nom en remarque, puis joignez la capture.')
                            ->rows(3),
                    ]),

                Section::make('Disponibilité & Options')
                    ->schema([
                        \Filament\Forms\Components\Select::make('applicable_type')
                            ->label('Afficher ce moyen de paiement pour :')
                            ->options([
                                'all' => '🌐 Tous les produits (Physiques & Digitaux)',
                                'digital' => '⚡ Uniquement Produits Digitaux / Abonnements (D17, Sobflous...)',
                                'physical' => '🚚 Uniquement Produits Physiques (Paiement à la livraison - COD)',
                            ])
                            ->default('all')
                            ->required()
                            ->helperText('Détermine si ce moyen de paiement apparaîtra sur les abonnements digitaux ou les colis physiques.'),

                        Grid::make(3)->schema([
                            Toggle::make('requires_screenshot')
                                ->label('Exiger une capture d\'écran du reçu')
                                ->default(true),

                            Toggle::make('is_active')
                                ->label('Activer sur le site')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Ordre d\'affichage')
                                ->numeric()
                                ->default(1),
                        ]),
                    ]),
            ]);
    }
}
