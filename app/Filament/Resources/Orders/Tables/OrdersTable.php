<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('tracking_code')
                    ->label('N° Commande')
                    ->copyable()
                    ->copyMessage('Code copié !')
                    ->weight('bold')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'digital_subscription' => 'Digital / Compte',
                        'physical' => 'Produit Physique',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'digital_subscription' => 'info',
                        'physical' => 'gray',
                        default => 'secondary',
                    }),

                TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable()
                    ->description(fn (Order $record): string => $record->customer_phone),

                TextColumn::make('wilaya')
                    ->label('Gouvernorat')
                    ->badge()
                    ->placeholder('Digital (En ligne)')
                    ->searchable(),

                TextColumn::make('payment_method')
                    ->label('Mode Paiement')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'd17' => 'D17 Poste',
                        'sobflous' => 'Sobflous',
                        'bank_transfer' => 'Virement RIB',
                        'cod' => 'Espèces / Livraison',
                        default => strtoupper($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'd17' => 'warning',
                        'bank_transfer' => 'info',
                        'cod' => 'success',
                        default => 'gray',
                    }),

                ImageColumn::make('payment_receipt')
                    ->label('Reçu D17')
                    ->square()
                    ->size(45)
                    ->placeholder('Aucun reçu')
                    ->extraImgAttributes(['class' => 'rounded shadow-sm cursor-pointer'])
                    ->imageUrl(fn (Order $record) => $record->payment_receipt_path ? route('admin.orders.receipt', $record) : null)
                    ->url(fn (Order $record) => $record->payment_receipt_path ? route('admin.orders.receipt', $record) : null, shouldOpenInNewTab: true),

                TextColumn::make('total_amount')
                    ->label('Montant Total')
                    ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . ' DT')
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (Order $record): string => $record->status_label)
                    ->color(fn (Order $record): string => $record->status_color),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut de la commande')
                    ->options([
                        'pending_payment' => 'En attente de paiement',
                        'processing' => 'En cours de traitement',
                        'delivered' => 'Livré / Terminé',
                        'cancelled' => 'Annulé',
                    ]),

                SelectFilter::make('type')
                    ->label('Type de produit')
                    ->options([
                        'physical' => 'Produit Physique',
                        'digital_subscription' => 'Digital / Abonnement',
                    ]),

                SelectFilter::make('payment_method')
                    ->label('Mode de paiement')
                    ->options([
                        'd17' => 'D17',
                        'sobflous' => 'Sobflous',
                        'bank_transfer' => 'Virement',
                        'cod' => 'Paiement à la livraison',
                    ]),

                TernaryFilter::make('has_receipt')
                    ->label('Avec reçu D17 / Virement')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('payment_receipt_path'),
                        false: fn ($query) => $query->whereNull('payment_receipt_path'),
                    ),
            ])
            ->recordActions([
                Action::make('preview_receipt')
                    ->label('Voir Reçu')
                    ->icon('heroicon-m-photo')
                    ->color('info')
                    ->tooltip('Voir la capture du reçu de paiement')
                    ->visible(fn (Order $record): bool => !empty($record->payment_receipt_path))
                    ->url(fn (Order $record): string => route('admin.orders.receipt', $record), shouldOpenInNewTab: true),

                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-m-chat-bubble-left-right')
                    ->color('success')
                    ->tooltip('Contacter le client sur WhatsApp avec message prérempli')
                    ->url(fn (Order $record): string => $record->whatsapp_chat_url, shouldOpenInNewTab: true),

                Action::make('deliver_digital')
                    ->label('Livrer Compte')
                    ->icon('heroicon-m-key')
                    ->color('primary')
                    ->visible(fn (Order $record): bool => $record->isDigital() && $record->status !== 'delivered')
                    ->form([
                        Textarea::make('digital_credentials')
                            ->label('Identifiants Netflix / Spotify ou Clé G2G achetée')
                            ->helperText('Collez ici les identifiants achetés depuis G2G ou votre fournisseur.')
                            ->placeholder("Email: client@netflix.com\nMot de passe: Pass123\nProfil: 2 (PIN: 8888)")
                            ->required()
                            ->rows(4),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update([
                            'digital_credentials' => $data['digital_credentials'],
                            'status' => 'delivered',
                            'payment_status' => 'verified',
                        ]);

                        Notification::make()
                            ->title('Compte livré avec succès !')
                            ->body('Le statut est passé à Livré et vous pouvez maintenant envoyer les identifiants au client par WhatsApp.')
                            ->success()
                            ->send();
                    }),

                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
