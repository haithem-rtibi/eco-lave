<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon')
                    ->label('')
                    ->formatStateUsing(fn ($state) => $state ?: '📁')
                    ->alignCenter(),

                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->square()
                    ->size(40)
                    ->placeholder('Aucune image'),

                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Category $record): string => '/c/' . $record->slug),

                TextColumn::make('parent.name')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? "↳ Sous-catégorie de {$state}" : '⭐ Catégorie Principale')
                    ->color(fn ($state) => $state ? 'gray' : 'primary'),

                TextColumn::make('products_count')
                    ->label('Produits')
                    ->counts('products')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                TextColumn::make('sort_order')
                    ->label('Ordre')
                    ->sortable()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                TernaryFilter::make('is_parent')
                    ->label('Niveau')
                    ->placeholder('Toutes les catégories')
                    ->trueLabel('Catégories Principales uniquement')
                    ->falseLabel('Sous-catégories uniquement')
                    ->queries(
                        true: fn ($query) => $query->whereNull('parent_id'),
                        false: fn ($query) => $query->whereNotNull('parent_id'),
                    ),

                SelectFilter::make('parent_id')
                    ->label('Filtrer par parente')
                    ->options(fn () => Category::whereNull('parent_id')->pluck('name', 'id')),

                TernaryFilter::make('is_active')
                    ->label('Statut actif'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('view_page')
                    ->label('Voir la page')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Category $record): string => route('category.show', $record->slug))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
