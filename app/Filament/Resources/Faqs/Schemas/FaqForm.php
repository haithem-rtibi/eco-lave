<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Cible & Affichage')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('product_id')
                                ->relationship('product', 'title')
                                ->label('Associer à un produit spécifique')
                                ->placeholder('FAQ Générale (Visible sur tout le site)'),

                            TextInput::make('sort_order')
                                ->label('Ordre d\'affichage')
                                ->numeric()
                                ->default(1),

                            Toggle::make('is_active')
                                ->label('Visible sur le site')
                                ->default(true),
                        ]),
                    ]),

                Section::make('Français (Langue Principale)')
                    ->schema([
                        TextInput::make('question_fr')
                            ->label('Question (FR) *')
                            ->placeholder('Ex: Comment vais-je recevoir mes accès Netflix ?')
                            ->required(),

                        Textarea::make('answer_fr')
                            ->label('Réponse (FR) *')
                            ->placeholder('Ex: Vos identifiants vous seront envoyés directement par WhatsApp ou email...')
                            ->required()
                            ->rows(3),
                    ]),

                Section::make('Arabe (اللغة العربية)')
                    ->collapsible()
                    ->schema([
                        TextInput::make('question_ar')
                            ->label('السؤال (بالعربية)')
                            ->placeholder('مثال: كيف أستلم بيانات حساب نتفليكس بعد الدفع؟'),

                        Textarea::make('answer_ar')
                            ->label('الجواب (بالعربية)')
                            ->placeholder('مثال: يتم إرسال بيانات الحساب مباشرة عبر تطبيق واتساب أو البريد الإلكتروني...')
                            ->rows(3),
                    ]),

                Section::make('Tunisien (تونسي / الدارجة)')
                    ->collapsible()
                    ->schema([
                        TextInput::make('question_tn')
                            ->label('السؤال بالدارجة التونسية')
                            ->placeholder('مثال: كفاش يوصلني الكونت بعد ما نخلص بـ D17؟'),

                        Textarea::make('answer_tn')
                            ->label('الجواب بالدارجة التونسية')
                            ->placeholder('مثال: يوصلك ميساج على الواتساب فيه الـ Email والمودباس في أقل من 15 دقيقة...')
                            ->rows(3),
                    ]),

                Section::make('English (Anglais)')
                    ->collapsible()
                    ->schema([
                        TextInput::make('question_en')
                            ->label('Question (EN)')
                            ->placeholder('e.g. How will I receive my account credentials?'),

                        Textarea::make('answer_en')
                            ->label('Answer (EN)')
                            ->placeholder('e.g. You will receive your login details via WhatsApp or email...')
                            ->rows(3),
                    ]),
            ]);
    }
}
