<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory, \App\Traits\HasAttachments;

    protected $table = 'tickets';

    protected $fillable = [
        'client_id',
        'project_id',
        'created_by',
        'assigned_to',
        'title',
        'description',
        'priority',
        'status',
    ];

    public const STATUS_OPEN = 'Open';
    public const STATUS_PENDING = 'Pending';
    public const STATUS_CLOSED = 'Closed';

    public const PRIORITY_LOW = 'Low';
    public const PRIORITY_MEDIUM = 'Medium';
    public const PRIORITY_HIGH = 'High';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies()
    {
        return $this->hasMany(TicketReply::class, 'ticket_id')->orderBy('created_at', 'asc');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function markAs(string $status)
    {
        $this->update(['status' => $status]);
        return $this;
    }
}
