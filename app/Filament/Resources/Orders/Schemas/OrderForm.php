<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Helpers\TunisiaGeography;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Statut & Type de Commande')
                    ->schema([
                        Grid::make(4)->schema([
                            TextInput::make('tracking_code')
                                ->label('Réf. Commande')
                                ->disabled()
                                ->dehydrated(),

                            Select::make('type')
                                ->label('Type')
                                ->options([
                                    'physical' => 'Produit Physique',
                                    'digital_subscription' => 'Digital / Abonnement',
                                ])
                                ->required(),

                            Select::make('status')
                                ->label('Statut de la commande')
                                ->options([
                                    'pending_payment' => 'En attente de paiement',
                                    'processing' => 'En cours de traitement',
                                    'delivered' => 'Livré / Terminé',
                                    'cancelled' => 'Annulé',
                                ])
                                ->required(),

                            Select::make('payment_status')
                                ->label('Statut du paiement')
                                ->options([
                                    'pending' => 'En attente de vérification',
                                    'uploaded' => 'Reçu envoyé (À vérifier)',
                                    'verified' => 'Paiement Confirmé',
                                    'failed' => 'Paiement Échoué / Rejeté',
                                ])
                                ->required(),
                        ]),
                    ]),

                Section::make('Informations du Client')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('customer_name')
                                ->label('Nom complet du client')
                                ->required(),

                            TextInput::make('customer_phone')
                                ->label('Téléphone (WhatsApp)')
                                ->tel()
                                ->required(),

                            TextInput::make('customer_email')
                                ->label('Adresse Email')
                                ->email(),
                        ]),

                        Grid::make(2)->schema([
                            Select::make('wilaya')
                                ->label('Gouvernorat (Wilaya)')
                                ->options(array_combine(TunisiaGeography::getWilayasList(), TunisiaGeography::getWilayasList()))
                                ->searchable(),

                            TextInput::make('delegation')
                                ->label('Ville / Délégation'),
                        ]),

                        Textarea::make('address')
                            ->label('Adresse de livraison complète')
                            ->rows(2),

                        Textarea::make('order_notes')
                            ->label('Remarque du client')
                            ->rows(2),
                    ]),

                Section::make('Paiement & Capture d\'écran du Reçu')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('payment_method')
                                ->label('Mode de paiement')
                                ->options([
                                    'd17' => 'D17 (Poste Tunisienne)',
                                    'sobflous' => 'Sobflous',
                                    'bank_transfer' => 'Virement Bancaire (RIB)',
                                    'cod' => 'Paiement à la livraison',
                                ])
                                ->required(),

                            TextInput::make('subtotal')
                                ->label('Sous-total (DT)')
                                ->numeric()
                                ->required(),

                            TextInput::make('total_amount')
                                ->label('Montant Total à payer (DT)')
                                ->numeric()
                                ->required(),
                        ]),

                        FileUpload::make('payment_receipt_path')
                            ->label('Reçu de paiement (Capture D17 / Virement)')
                            ->disk('local')
                            ->visibility('private')
                            ->directory('receipts')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->image()
                            ->imageEditor(),
                    ]),

                Section::make('Fulfillment Digital (G2G / Comptes)')
                    ->schema([
                        Textarea::make('digital_credentials')
                            ->label('Données du compte / Clé à livrer au client')
                            ->helperText('Ce texte sera automatiquement inséré dans le message WhatsApp prérempli lors du clic sur Contacter.')
                            ->placeholder("Compte Netflix Premium :\nEmail: compte12@gmail.com\nMot de passe: Net#2026\nProfil N°: 3 (PIN: 1122)")
                            ->rows(4),

                        Textarea::make('admin_notes')
                            ->label('Notes privées pour l\'administrateur')
                            ->placeholder('Ex: Acheté sur G2G commande #92837 à 4.20$')
                            ->rows(2),
                    ]),
            ]);
    }
}
