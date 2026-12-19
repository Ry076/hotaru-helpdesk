<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'login_id',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Tiket yang dibuat oleh user
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    // Tiket yang ditugaskan kepada petugas
    public function assignmentsAsStaff(): HasMany
    {
        return $this->hasMany(Assignment::class, 'staff_id');
    }

    // Penugasan yang dibuat oleh admin
    public function assignmentsCreated(): HasMany
    {
        return $this->hasMany(Assignment::class, 'assigned_by');
    }

    // Balasan tiket yang dibuat oleh user
    public function ticketReplies(): HasMany
    {
        return $this->hasMany(TicketReply::class);
    }

    // Riwayat perubahan status yang dilakukan user
    public function ticketStatusHistories(): HasMany
    {
        return $this->hasMany(TicketStatusHistory::class, 'changed_by');
    }
}