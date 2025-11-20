<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'comuna',
        'message',
    ];

    public function services()
    {
        return $this->belongsToMany(Service::class)->withTimestamps();
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ConsultationReply::class);
    }

    public function latestReply(): HasOne
    {
        return $this->hasOne(ConsultationReply::class)->latestOfMany();
    }
}
