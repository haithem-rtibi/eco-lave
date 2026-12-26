<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_url')
                    ->label('Image')
                    ->square()
                    ->size(50)
                    ->defaultImageUrl('https://images.unsplash.com/photo-1526738549149-8e07eca6c147?w=100&auto=format&fit=crop&q=80'),

                TextColumn::make('title')
                    ->label('Produit / Offre')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (Product $record): string => $record->badge ?: '/p/' . $record->slug),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'digital_subscription' => 'Digital',
                        'physical' => 'Physique',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'digital_subscription' => 'info',
                        'physical' => 'gray',
                        default => 'secondary',
                    }),

                TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-')
                    ->description(fn (Product $record): ?string => $record->subcategory?->name ? '↳ ' . $record->subcategory->name : null),

                TextColumn::make('price')
                    ->label('Prix')
                    ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . ' DT')
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('compare_price')
                    ->label('Ancien Prix')
                    ->formatStateUsing(fn ($state) => $state ? number_format((float)$state, 2) . ' DT' : '-')
                    ->color('gray'),

                TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->formatStateUsing(fn ($state) => $state === null ? 'Illimité' : (string) $state)
                    ->badge()
                    ->color(fn ($state) => ($state === null || $state > 5) ? 'success' : ($state > 0 ? 'warning' : 'danger'))
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),

                IconColumn::make('is_featured')
                    ->label('En Vedette')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Filtrer par Catégorie')
                    ->relationship('category', 'name'),

                SelectFilter::make('type')
                    ->label('Type de produit')
                    ->options([
                        'physical' => 'Produit Physique',
                        'digital_subscription' => 'Digital / Abonnement',
                    ]),

                SelectFilter::make('is_active')
                    ->label('Disponibilité')
                    ->options([
                        1 => 'Actif',
                        0 => 'Désactivé',
                    ]),
            ])
            ->recordActions([
                Action::make('view_page')
                    ->label('Voir Page')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('secondary')
                    ->url(fn (Product $record): string => url('/p/' . $record->slug), shouldOpenInNewTab: true),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
