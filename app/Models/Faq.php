<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'question_fr',
        'answer_fr',
        'question_ar',
        'answer_ar',
        'question_en',
        'answer_en',
        'question_tn',
        'answer_tn',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getQuestionAttribute(): string
    {
        $locale = app()->getLocale();
        $field = 'question_' . $locale;

        return !empty($this->$field) ? $this->$field : $this->question_fr;
    }

    public function getAnswerAttribute(): string
    {
        $locale = app()->getLocale();
        $field = 'answer_' . $locale;

        return !empty($this->$field) ? $this->$field : $this->answer_fr;
    }
}
