<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderDemoSeeder extends Seeder
{
    public function run(): void
    {
        $pNet = Product::where('slug', 'netflix-premium-4k-1-mois')->first();
        $pWat = Product::where('slug', 'smart-watch-ultra-series-9')->first();
        $pSpo = Product::where('slug', 'spotify-premium-3-mois')->first();

        // 1. Netflix Order (Processing)
        $o1 = Order::firstOrCreate(['tracking_code' => 'ORD-NET78A'], [
            'type' => 'digital_subscription',
            'customer_name' => 'Foulen Ben Foulen',
            'customer_phone' => '22111333',
            'customer_email' => 'foulen@gmail.com',
            'subtotal' => 18.00,
            'total_amount' => 18.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'processing',
            'order_notes' => 'Paiement envoyé par D17 à 14h30',
        ]);
        if ($pNet) {
            OrderItem::firstOrCreate(['order_id' => $o1->id], [
                'product_id' => $pNet->id,
                'product_title' => $pNet->title,
                'product_type' => $pNet->type,
                'price' => $pNet->price,
                'quantity' => 1,
                'total' => $pNet->price,
            ]);
        }

        // 2. Physical Watch Order (Pending)
        $o2 = Order::firstOrCreate(['tracking_code' => 'ORD-WAT54B'], [
            'type' => 'physical',
            'customer_name' => 'Kais Saidi',
            'customer_phone' => '98765432',
            'customer_email' => 'kais.saidi@gmail.com',
            'wilaya' => 'Sousse',
            'delegation' => 'Hammam Sousse',
            'address' => 'Résidence Les Palmiers, Kantaoui',
            'subtotal' => 69.00,
            'shipping_cost' => 7.00,
            'total_amount' => 76.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending_payment',
        ]);
        if ($pWat) {
            OrderItem::firstOrCreate(['order_id' => $o2->id], [
                'product_id' => $pWat->id,
                'product_title' => $pWat->title,
                'product_type' => $pWat->type,
                'price' => $pWat->price,
                'quantity' => 1,
                'total' => $pWat->price,
            ]);
        }

        // 3. Spotify Order (Delivered with credentials)
        $o3 = Order::firstOrCreate(['tracking_code' => 'ORD-SPO91C'], [
            'type' => 'digital_subscription',
            'customer_name' => 'Mariem Trabelsi',
            'customer_phone' => '55443322',
            'customer_email' => 'mariem@gmail.com',
            'subtotal' => 24.00,
            'total_amount' => 24.00,
            'payment_method' => 'd17',
            'payment_status' => 'verified',
            'status' => 'delivered',
            'digital_credentials' => "Compte Spotify Premium (3 Mois) :\nEmail: mariem.spot@tnstore.com\nMot de passe: Music#2026\nType: Individuel Garanti",
        ]);
        if ($pSpo) {
            OrderItem::firstOrCreate(['order_id' => $o3->id], [
                'product_id' => $pSpo->id,
                'product_title' => $pSpo->title,
                'product_type' => $pSpo->type,
                'price' => $pSpo->price,
                'quantity' => 1,
                'total' => $pSpo->price,
            ]);
        }
    }
}
