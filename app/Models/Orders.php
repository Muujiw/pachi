<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'plushie',
        'total',
        
        
        'payment_intent_id',
        'payment_intent_status',
        'invoice_url',
        'quantities',
        'prices',
        'address',
        'city',
        'zip',
        'country',
        'name',
        'email',
        'track_id',
        'tracking_site',
    ];

    /**
     * Get the user that owns the order.
     */

    public function user()
    
        {
            return $this->belongsTo(User::class);
        }

        protected $guarded = [];
}
