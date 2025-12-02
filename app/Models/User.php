<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Primary Key
    protected $primaryKey = 'user_id';

    // Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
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

    // ==========================================
    // RELASI DATABASE
    // ==========================================
    
    public function donations()
    {
        return $this->hasMany(Donation::class, 'user_id', 'user_id');
    }

    public function followedCampaigns(): BelongsToMany
    {
        return $this->belongsToMany(
            Campaign::class,
            'campaign_followers',
            'user_id',
            'campaign_id',
            'user_id',
            'campaign_id'
        );
    }

    // ==========================================
    // MAGIC ACCESSOR (KODE BARU ANDA)
    // ==========================================
    // Ini diletakkan di dalam class, paling bawah
    
    public function getAvatarUrlAttribute()
    {
        // 1. Jika user punya foto di database, pakai itu
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }

        // 2. Jika tidak punya, pakai API UI Avatars (Inisial Nama)
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&color=7F9CF5&background=EBF4FF&bold=true";
    }
}