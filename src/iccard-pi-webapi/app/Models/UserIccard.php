<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserIccard extends Model
{
    use SoftDeletes;

    protected $table = 'user_iccard';

    protected $fillable = [
        'user_id',
        'iccard_uid',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * UserIccardに関連するUserを取得
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
