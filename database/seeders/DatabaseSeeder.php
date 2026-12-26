<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin
        $adminEmail = env('SEED_ADMIN_EMAIL', 'admin@example.com');
        $adminPassword = env('SEED_ADMIN_PASSWORD', 'ChangeMe!2026');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Store Admin',
                'password' => Hash::make($adminPassword),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Default Store Settings
        $settings = [
            'store_name' => 'TN Store - Boutique Officielle',
            'store_tagline' => 'Le N°1 des abonnements digitaux et produits high-tech en Tunisie',
            'whatsapp_number' => '21629888999',
            'currency' => 'DT',
            'shipping_fee' => '7.00',
            'announcement_bar' => 'Livraison Express 24h & Activation immédiate des abonnements par WhatsApp !',
        ];

        foreach ($settings as $key => $value) {
            StoreSetting::set($key, $value);
        }

        // 3. Default Payment Methods
        PaymentMethod::updateOrCreate(
            ['code' => 'd17'],
            [
                'name' => 'D17 (Poste Tunisienne)',
                'subtitle' => 'Paiement instantané et sécurisé via l\'application D17',
                'account_number' => '29 888 999',
                'account_name' => 'TN Store',
                'instructions' => "Veuillez effectuer le paiement de la somme exacte vers notre numéro D17 ci-dessus. N'oubliez pas d'ajouter votre nom ou numéro de commande en remarque, puis joignez la capture du reçu ci-dessous.",
                'badge' => 'Recommandé',
                'applicable_type' => 'digital',
                'requires_screenshot' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'sobflous'],
            [
                'name' => 'Sobflous',
                'subtitle' => 'Paiement en ligne par votre solde Sobflous',
                'account_number' => '29 888 999',
                'account_name' => 'TN Store Sobflous',
                'instructions' => 'Transférez le montant vers notre compte Sobflous et téléversez la preuve de paiement.',
                'badge' => null,
                'applicable_type' => 'digital',
                'requires_screenshot' => true,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'bank_transfer'],
            [
                'name' => 'Virement Bancaire (RIB)',
                'subtitle' => 'Virement bancaire direct vers notre compte',
                'account_number' => '08 012 01234567890 45',
                'account_name' => 'TN STORE SARL (BIAT)',
                'instructions' => 'Faites le virement vers le RIB indiqué ci-dessus. Joignez la capture de l\'ordre de virement pour valider instantanément votre commande.',
                'badge' => null,
                'applicable_type' => 'all',
                'requires_screenshot' => true,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'cod'],
            [
                'name' => 'Paiement à la livraison (Espèces)',
                'subtitle' => 'Payez en espèces lorsque le livreur arrive chez vous',
                'account_number' => null,
                'account_name' => null,
                'instructions' => 'Valable uniquement pour les produits physiques. Vous payez en espèces à la réception de votre colis.',
                'badge' => 'Simple & Sûr',
                'applicable_type' => 'physical',
                'requires_screenshot' => false,
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        // 4. Seed High-Converting Products (Digital & Physical)
        Product::updateOrCreate(
            ['slug' => 'netflix-premium-4k-1-mois'],
            [
                'type' => 'digital_subscription',
                'title' => 'Compte Netflix Premium 4K UHD (1 Mois Garanti)',
                'price' => 18.00,
                'compare_price' => 28.00,
                'badge' => 'Best Seller',
                'short_description' => 'Profil privé avec code PIN personnel. Qualité Ultra HD 4K, sans coupure, garanti 30 jours avec support réactif.',
                'description' => "Profitez de tout le catalogue Netflix en Ultra HD 4K sur votre TV, PC, Téléphone ou Tablette.\n\n✨ **Ce que vous recevez :**\n- Un profil privé avec votre nom et votre code PIN sécurisé.\n- Qualité 4K HDR avec son immersif.\n- Activation immédiate après confirmation du paiement D17.\n- Garantie de remplacement immédiat pendant toute la durée (30 jours).\n- Assistance WhatsApp disponible 7j/7.",
                'thumbnail' => 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Profil 100% Privé avec code PIN',
                    'Qualité Ultra HD 4K & Dolby Vision',
                    'Fonctionne sur Smart TV, Box, Smartphone & PC',
                    'Livraison express en 15 minutes sur WhatsApp',
                    'Garantie totale 30 jours avec remplacement gratuit'
                ],
                'stock_quantity' => 50,
                'digital_notes' => 'Livré sous 15-30 minutes sur WhatsApp ou par Email après validation de votre reçu D17.',
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'spotify-premium-3-mois'],
            [
                'type' => 'digital_subscription',
                'title' => 'Abonnement Spotify Premium Individuel (3 Mois)',
                'price' => 24.00,
                'compare_price' => 39.00,
                'badge' => 'Promo Spéciale',
                'short_description' => 'Écoutez votre musique sans publicité, téléchargez hors connexion et profitez du son très haute qualité.',
                'description' => "Activation sur votre propre compte ou nouveau compte selon votre choix. Musique illimitée, mode hors ligne et zéro publicité.\n\n🎧 **Avantages :**\n- Musique sans interruption publicitaire.\n- Téléchargement des morceaux pour écoute sans connexion internet.\n- Saut illimité de pistes.\n- Qualité audio exceptionnelle 320 kbps.",
                'thumbnail' => 'https://images.unsplash.com/photo-1614680376593-902f749f7ffc?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Zéro publicité et sauts de titres illimités',
                    'Téléchargement de musique hors-ligne',
                    'Qualité audio maximale (320 kbps)',
                    'Livraison sur WhatsApp en 15 minutes',
                    'Garantie de 90 jours'
                ],
                'stock_quantity' => 35,
                'digital_notes' => 'Activation directe par lien d\'invitation officiel ou compte fourni avec garantie.',
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'smart-watch-ultra-series-9'],
            [
                'type' => 'physical',
                'title' => 'Montre Connectée Smart Watch Ultra Series 9 Pro Max',
                'price' => 69.00,
                'compare_price' => 110.00,
                'badge' => 'Promo -38%',
                'short_description' => 'Écran AMOLED HD 2.02 pouces, boîtier en titane ultra-résistant, appels Bluetooth, capteurs de santé et 2 bracelets offerts.',
                'description' => "La montre connectée la plus complète et élégante du marché tunisien. Compatible avec iPhone (iOS) et Android.\n\n⌚ **Fonctionnalités avancées :**\n- Passez et recevez vos appels téléphoniques directement depuis la montre.\n- Notifications WhatsApp, Facebook, Instagram et SMS.\n- Suivi de la fréquence cardiaque, oxygène sanguin (SpO2) et tension artérielle.\n- Plus de 50 modes sportifs avec calcul des calories.\n- Autonomie de batterie jusqu'à 5 jours d'utilisation.\n- 2 bracelets inclus dans la boîte (Silicone sport + Tissu alpine).",
                'thumbnail' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Écran géant AMOLED 2.02 pouces HD',
                    'Appels Bluetooth & Notifications (WhatsApp, FB)',
                    'Capteurs de santé (Cœur, Tension, Sommeil)',
                    'Résistante à l\'eau et aux chocs (IP68)',
                    'Livraison rapide sur toute la Tunisie (24-48h)',
                    'Paiement à la livraison après vérification du colis'
                ],
                'stock_quantity' => 20,
                'sku' => 'SW-ULTRA-9',
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'ecouteurs-sans-fil-anc-pro'],
            [
                'type' => 'physical',
                'title' => 'Écouteurs Sans Fil Wireless Pro avec Réduction de Bruit',
                'price' => 39.00,
                'compare_price' => 65.00,
                'badge' => 'Offre Limitée',
                'short_description' => 'Son basse profonde, autonomie 24h avec boîtier de charge rapide, contrôle tactile et réduction active du bruit.',
                'description' => "Des écouteurs sans fil bluetooth 5.3 avec son haute définition et basses immersives. Parfaits pour la musique, le sport et les appels téléphoniques sans bruit de fond.",
                'thumbnail' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Son stéréo Hi-Fi avec basses puissantes',
                    'Microphone HD pour des appels clairs',
                    'Boîtier de charge avec écran LED indicateur',
                    'Autonomie cumulée de 24 heures',
                    'Livraison à domicile partout en Tunisie'
                ],
                'stock_quantity' => 45,
                'sku' => 'EAR-ANC-PRO',
                'is_active' => true,
                'is_featured' => false,
            ]
        );

        // 5. Seed Multilingual FAQs
        \App\Models\Faq::updateOrCreate(
            ['question_fr' => 'Comment se passe la livraison de mon compte digital ?'],
            [
                'answer_fr' => 'Après avoir validé votre commande et envoyé votre reçu D17, notre équipe active votre compte et vous transmet les accès sur WhatsApp en moins de 15 minutes.',
                'question_ar' => 'كيف تتم عملية تسليم الحساب الرقمي؟',
                'answer_ar' => 'بعد تأكيد الطلب وإرفاق وصل D17، يقوم فريقنا بتجهيز الحساب وإرسال بيانات الدخول عبر واتساب في أقل من 15 دقيقة.',
                'question_tn' => 'كيفاش يوصلني الكونت بعد ما نشري؟',
                'answer_tn' => 'بعد ما تعدي الكوموند وتبعث الروسو متاع الـ D17، نحضرولك الكونت ونبعثولك المودباس على الواتساب في أقل من درجين.',
                'question_en' => 'How will I receive my digital account?',
                'answer_en' => 'After placing your order and uploading your D17 receipt, our team prepares your account and delivers the credentials via WhatsApp within 15 minutes.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        \App\Models\Faq::updateOrCreate(
            ['question_fr' => 'Comment payer avec D17 ?'],
            [
                'answer_fr' => 'Ouvrez l\'application D17 de la Poste Tunisienne, choisissez Transfert d\'argent vers notre numéro officiel, puis capturez l\'écran de validation et joignez-le lors de votre commande.',
                'question_ar' => 'كيف يمكنني الدفع عبر D17؟',
                'answer_ar' => 'افتح تطبيق D17 للبريد التونسي، اختر تحويل أموال إلى رقمنا الرسمي، ثم خذ لقطة شاشة للوصل وأرفقها في صفحة الطلب.',
                'question_tn' => 'كفاش نخلص بالـ D17؟',
                'answer_tn' => 'حل أبليكاسيون D17، اعمل تحويل لنومرو المتجر، صور الروسو وحطو في الموقع ولا ابعثهولنا على الواتساب.',
                'question_en' => 'How to pay using D17?',
                'answer_en' => 'Open the Tunisia Post D17 app, transfer to our store number, and upload the confirmation screenshot during checkout.',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        \App\Models\Faq::updateOrCreate(
            ['question_fr' => 'Quelle est la garantie sur les abonnements ?'],
            [
                'answer_fr' => 'Tous nos comptes bénéficient d\'une garantie de remplacement immédiat pendant toute la période de validité. Support WhatsApp disponible 7j/7.',
                'question_ar' => 'ما هو الضمان على الاشتراكات الرقمية؟',
                'answer_ar' => 'جميع الحسابات مشمولة بضمان استبدال فوري طوال فترة الاشتراك، مع دعم فني متواصل عبر واتساب.',
                'question_tn' => 'شنوة الضمان على الكونتات؟',
                'answer_tn' => 'كونتك مضمون 100% كامل المدة، كان طاحت حاجة نبدلوهولك فيسع ومعاك على الواتساب 7 أيام على 7.',
                'question_en' => 'What warranty do you offer on subscriptions?',
                'answer_en' => 'All accounts include 100% warranty coverage and instant replacement during the subscription period with 7/7 WhatsApp support.',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );
    }
}

