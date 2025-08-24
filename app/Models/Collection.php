<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'waste_report_id',
        'collector_id',
        'assigned_by',
        'scheduled_date',
        'status',
        'assigned_at',
        'accepted_at',
        'started_at',
        'completed_at',
        'notes',
        'collected_quantity',
        'completion_photo'
    ];

    protected $casts = [
        'collected_quantity' => 'decimal:2',
        'scheduled_date' => 'date',
        'assigned_at' => 'datetime',
        'accepted_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relations
    public function wasteReport()
    {
        return $this->belongsTo(WasteReport::class);
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes
    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Helper methods
    public function isAssigned()
    {
        return $this->status === 'assigned';
    }

    public function isAccepted()
    {
        return $this->status === 'accepted';
    }

    public function isInProgress()
    {
        return $this->status === 'in_progress';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }
}
