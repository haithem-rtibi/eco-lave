<?php

namespace App\Filament\Resources\PaymentMethods\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentMethodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                TextColumn::make('name')
                    ->label('Moyen de Paiement')
                    ->weight('bold')
                    ->description(fn ($record) => $record->account_number ? 'N° : ' . $record->account_number : 'Espèces à la livraison'),

                TextColumn::make('code')
                    ->label('Code')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('badge')
                    ->label('Badge')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-'),

                TextColumn::make('applicable_type')
                    ->label('Produits Cibles')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'digital' => '⚡ Digitaux',
                        'physical' => '🚚 Physiques (COD)',
                        default => '🌐 Tous',
                    })
                    ->color(fn ($state) => match($state) {
                        'digital' => 'info',
                        'physical' => 'warning',
                        default => 'success',
                    }),

                IconColumn::make('requires_screenshot')
                    ->label('Capture Reçu')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('Actif sur le site')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
