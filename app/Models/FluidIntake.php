<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FluidIntake extends Model
{
    use HasFactory;
    protected $table = 'fluid_intakes';
    protected $fillable = [
        'user_id',
        'amount_ml',
        'type',
        'logged_at',
    ];
    protected $casts = [
        'logged_at' => 'datetime',
    ];
    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

}
