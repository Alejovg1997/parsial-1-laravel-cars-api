<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Maintenance extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'car_id',
        'maintenance_type',
        'maintenance_description',
        'maintenance_cost',
        'maintenance_date',
        'is_completed',
        'mechanic_name',
        'next_maintenance_km'
    ];
    public function car(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(car::class, 'car_id');
    }
}
