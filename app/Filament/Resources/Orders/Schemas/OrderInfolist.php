<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. Articles Commandés (Produits / Abonnements)
                Section::make('Articles de la commande')
                    ->icon('heroicon-m-shopping-bag')
                    ->description('Détail des produits et options choisis par le client')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('Articles de la commande')
                            ->schema([
                                Grid::make(5)->schema([
                                    TextEntry::make('product_title')
                                        ->label('Produit / Offre')
                                        ->weight('bold')
                                        ->columnSpan(2),

                                    TextEntry::make('product_type')
                                        ->label('Type')
                                        ->badge()
                                        ->formatStateUsing(fn ($state) => $state === 'digital_subscription' ? 'Digital / Compte' : 'Physique')
                                        ->color(fn ($state) => $state === 'digital_subscription' ? 'info' : 'gray'),

                                    TextEntry::make('quantity')
                                        ->label('Quantité'),

                                    TextEntry::make('total')
                                        ->label('Total')
                                        ->weight('bold')
                                        ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . ' DT'),
                                ]),
                            ])
                            ->columnSpanFull(),

                        Grid::make(3)->schema([
                            TextEntry::make('subtotal')
                                ->label('Sous-total')
                                ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . ' DT'),

                            TextEntry::make('shipping_cost')
                                ->label('Frais de livraison')
                                ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . ' DT'),

                            TextEntry::make('total_amount')
                                ->label('Montant Total')
                                ->weight('bold')
                                ->color('primary')
                                ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . ' DT'),
                        ]),

                        TextEntry::make('order_notes')
                            ->label('Remarque du client')
                            ->placeholder('Aucune remarque')
                            ->columnSpanFull(),

                        TextEntry::make('custom_fields')
                            ->label('Informations personnalisées renseignées par le client')
                            ->formatStateUsing(function ($state) {
                                if (empty($state) || ! is_array($state)) {
                                    return 'Aucune';
                                }
                                $lines = [];
                                foreach ($state as $field) {
                                    $label = e($field['label'] ?? $field['key'] ?? '');
                                    $value = e($field['value'] ?? '');
                                    $lines[] = "<strong>{$label}</strong> : {$value}";
                                }
                                return new \Illuminate\Support\HtmlString(implode('<br>', $lines));
                            })
                            ->visible(fn ($record) => ! empty($record->custom_fields))
                            ->columnSpanFull(),
                    ]),

                // 2. Preuve de Paiement (Screenshot Reçu D17 / Virement)
                Section::make('Paiement & Reçu (Screenshot D17 / Virement)')
                    ->icon('heroicon-m-credit-card')
                    ->description('Vérifiez la preuve de paiement envoyée par le client')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('payment_method')
                                ->label('Mode de Paiement')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'd17' => 'D17 Poste Tunisienne',
                                    'sobflous' => 'Sobflous',
                                    'bank_transfer' => 'Virement Bancaire (RIB)',
                                    'cod' => 'Paiement à la livraison',
                                    default => strtoupper($state),
                                })
                                ->color(fn (string $state): string => match ($state) {
                                    'd17' => 'warning',
                                    'bank_transfer' => 'info',
                                    'cod' => 'success',
                                    default => 'gray',
                                }),

                            TextEntry::make('payment_status')
                                ->label('Statut du Paiement')
                                ->badge()
                                ->formatStateUsing(fn ($state) => match ($state) {
                                    'pending' => 'En attente de vérification',
                                    'uploaded' => 'Reçu envoyé (À vérifier)',
                                    'verified' => 'Paiement validé',
                                    'failed' => 'Paiement rejeté',
                                    default => $state,
                                })
                                ->color(fn ($state) => match ($state) {
                                    'verified' => 'success',
                                    'failed' => 'danger',
                                    'uploaded' => 'warning',
                                    default => 'secondary',
                                }),

                            TextEntry::make('status')
                                ->label('Statut de la commande')
                                ->badge()
                                ->formatStateUsing(fn (Order $record): string => $record->status_label)
                                ->color(fn (Order $record): string => $record->status_color),
                        ]),

                        ImageEntry::make('payment_receipt')
                            ->label('Capture d\'écran du Reçu de Paiement')
                            ->height(350)
                            ->extraImgAttributes(['class' => 'rounded-xl shadow-md border border-gray-200 object-contain max-w-md'])
                            ->imageUrl(fn (Order $record) => $record->payment_receipt_path ? route('admin.orders.receipt', $record) : null)
                            ->url(fn (Order $record) => $record->payment_receipt_path ? route('admin.orders.receipt', $record) : null, shouldOpenInNewTab: true)
                            ->placeholder('Aucun reçu téléversé pour le moment')
                            ->columnSpanFull(),
                    ]),

                // 3. Coordonnées du Client & Livraison
                Section::make('Informations du Client & Livraison')
                    ->icon('heroicon-m-user')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('customer_name')
                                ->label('Nom du client')
                                ->weight('bold'),

                            TextEntry::make('customer_phone')
                                ->label('Téléphone')
                                ->url(fn (Order $record) => $record->whatsapp_chat_url, shouldOpenInNewTab: true)
                                ->suffix(' (Ouvrir WhatsApp)'),

                            TextEntry::make('customer_email')
                                ->label('Email')
                                ->placeholder('-'),
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('wilaya')
                                ->label('Gouvernorat (Wilaya)')
                                ->placeholder('Digital (En ligne)'),

                            TextEntry::make('delegation')
                                ->label('Délégation / Ville')
                                ->placeholder('-'),
                        ]),

                        TextEntry::make('address')
                            ->label('Adresse de livraison')
                            ->placeholder('Non requis pour les abonnements digitaux')
                            ->columnSpanFull(),
                    ]),

                // 4. Fulfillment Digital & Notes Administrateur
                Section::make('Livraisons & Notes Internes')
                    ->icon('heroicon-m-bolt')
                    ->schema([
                        TextEntry::make('digital_credentials')
                            ->label('Identifiants / Compte livré')
                            ->placeholder('Aucun compte attribué pour le moment')
                            ->columnSpanFull(),

                        TextEntry::make('admin_notes')
                            ->label('Notes privées (Admin)')
                            ->placeholder('Aucune note interne')
                            ->columnSpanFull(),

                        Grid::make(2)->schema([
                            TextEntry::make('created_at')
                                ->label('Date de commande')
                                ->dateTime('d/m/Y H:i'),

                            TextEntry::make('updated_at')
                                ->label('Dernière mise à jour')
                                ->dateTime('d/m/Y H:i'),
                        ]),
                    ]),
            ]);
    }
}
