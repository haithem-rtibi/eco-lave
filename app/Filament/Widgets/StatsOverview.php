<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pendingOrders = Order::where('status', 'pending_payment')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $activeProducts = Product::where('is_active', true)->count();

        return [
            Stat::make('Commandes en Attente', $pendingOrders)
                ->description('À vérifier (D17 / Virement / Tel)')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingOrders > 0 ? 'warning' : 'gray'),

            Stat::make('Commandes en Traitement', $processingOrders)
                ->description('À expédier ou acheter sur G2G')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('info'),

            Stat::make('Commandes Livrées', $deliveredOrders)
                ->description('Total livrées avec succès')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Chiffre d\'Affaires Livré', number_format((float)$totalRevenue, 2) . ' DT')
                ->description($activeProducts . ' produits actifs au catalogue')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
