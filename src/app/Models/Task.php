<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // 一括代入を許可するカラム
    protected $fillable = [
        'title',
        'is_completed',
    ];

    // 型キャスト
    protected $casts = [
        'is_completed' => 'boolean',
    ];
}
