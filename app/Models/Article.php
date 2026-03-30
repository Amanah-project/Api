<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;

class Article extends Model
{

    protected $fillable = [
        'title',
        'url',
        'load_text',
        'language',
        'type',
        'published_at',
        'author',
        'accepted_at',
        'accepted_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'accepted_at' => 'datetime',
        'accepted_by' => 'integer'
];

    protected $attributes = [
        'type' => 'news',
    ];

    public function scopeAccepted(Builder $query)
    {
        return $query->whereNotNull('accepted_at');
    }
}
