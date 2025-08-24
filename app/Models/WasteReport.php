<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WasteReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'quantity',
        'waste_type',
        'urgency',
        'latitude',
        'longitude',
        'address',
        'photo',
        'status',
        'reported_at',
        'scheduled_at',
        'collected_at'
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'reported_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'collected_at' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation creator (fallback sur user_id)
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function collection()
    {
        return $this->hasOne(Collection::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeCollected($query)
    {
        return $query->where('status', 'collected');
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isAssigned()
    {
        return $this->status === 'assigned';
    }

    public function isCollected()
    {
        return $this->status === 'collected';
    }
}
