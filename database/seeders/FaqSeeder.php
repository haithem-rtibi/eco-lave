<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        Faq::updateOrCreate(
            ['question_fr' => 'Comment s\'effectue la livraison de mon compte Netflix ou Spotify ?'],
            [
                'answer_fr' => 'Après vérification de votre paiement D17 ou virement, nous vous envoyons directement les identifiants (Email, Mot de passe et profil avec code PIN) par WhatsApp ou par Email sous 15 à 30 minutes.',
                'question_ar' => 'كيف يتم استلام حساب نتفليكس أو سبوتيفاي بعد الدفع؟',
                'answer_ar' => 'بعد التحقق من وصل الدفع عبر D17 أو التحويل البنكي، نقوم بإرسال بيانات الحساب (البريد الإلكتروني، كلمة السر، ورقم الملف الشخصي مع رمز PIN) مباشرة عبر تطبيق واتساب أو بريدك الإلكتروني في غضون 15 إلى 30 دقيقة.',
                'question_tn' => 'كفاش يوصلني كونت الناتفليكس ولا سبوتيفاي بعد ما نخلّص؟',
                'answer_tn' => 'أول ما تتعدى الكوموند وتخلّص بالـ D17 وتبعثلنا الروسو، نبعثولك الـ Email والمودباس والـ PIN متاعك في ميساج واتساب ولا إيميل في أقل من ربع ساعة.',
                'question_en' => 'How will I receive my Netflix or Spotify credentials?',
                'answer_en' => 'Once your D17 or bank transfer is verified, we deliver your credentials (Email, Password, and Profile PIN) directly via WhatsApp or Email within 15-30 minutes.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Faq::updateOrCreate(
            ['question_fr' => 'Quels sont les délais de livraison pour les produits physiques ?'],
            [
                'answer_fr' => 'Pour les produits physiques (Montres connectées, écouteurs, etc.), nous livrons sur l\'ensemble des 24 gouvernorats tunisiens sous 24h à 48h. Le paiement s\'effectue en espèces directement au livreur.',
                'question_ar' => 'ما هي مدة التوصيل للمنتجات المادية؟',
                'answer_ar' => 'بالنسبة للمنتجات المادية، يتم التوصيل إلى كامل تراب الجمهورية التونسية (24 ولاية) خلال 24 إلى 48 ساعة. والدفع يكون نقداً عند الاستلام.',
                'question_tn' => 'وقتاش تخلطلي السلعة للدار وفين توصلوا؟',
                'answer_tn' => 'نوصلوا لكامل تراب الجمهورية في الـ 24 ولاية كاملة في 24 إلى 48 ساعة كأقصى تقدير، وتخلّص الليفرور يد بيد كيوصلك الكولي.',
                'question_en' => 'What are the delivery times for physical items?',
                'answer_en' => 'For physical items, we deliver to all 24 Tunisian governorates within 24 to 48 hours. Cash on delivery is accepted.',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        Faq::updateOrCreate(
            ['question_fr' => 'Que faire si mon abonnement rencontre un problème ?'],
            [
                'answer_fr' => 'Tous nos abonnements bénéficient d\'une garantie totale pendant toute la durée achetée. En cas de souci, contactez-nous simplement sur WhatsApp et nous réactivons votre compte immédiatement.',
                'question_ar' => 'ماذا أفعل في حال واجهت مشكلة في الحساب؟',
                'answer_ar' => 'جميع اشتراكاتنا مضمونة 100% طيلة فترة الاشتراك. في حال حدوث أي انقطاع، تواصل معنا عبر واتساب وسيتم حل المشكلة أو استبدال الحساب فوراً.',
                'question_tn' => 'كان الكونت يقص ولا فما مشكلة شتعملولي؟',
                'answer_tn' => 'الكونت مضمون 100% طول مدة الأبونمان. كان صارتلك أي مشكلة كلمنا على الواتساب نصلحوهالك ولا نعطيوك كونت جديد في دقيقة.',
                'question_en' => 'What if I face an issue with my subscription?',
                'answer_en' => 'All subscriptions include a 100% replacement guarantee for their entire duration. Simply text us on WhatsApp and we will fix or replace it immediately.',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );
    }
}
