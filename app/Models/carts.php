<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class carts extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'user_id',
        'plushie_id',
        'amount',
    ];

    protected $guarded = [];

    /**
     * Get the user that owns the carts.
     */

    public function user()

    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the plushie that owns the carts.
     */

    public function plushie()

    {
        return $this->belongsTo(Plushie::class);
    }
}
