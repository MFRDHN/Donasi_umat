<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // 1. Beri tahu nama Primary Key kustom Anda
    protected $primaryKey = 'category_id';

    // 2. Izinkan kolom ini diisi
    protected $fillable = [
        'name',
        'description',
    ];

    // Relasi: Kategori ini punya banyak campaign
    public function campaigns()
    {
        return $this->hasMany(Campaign::class, 'category_id', 'category_id');
    }
}