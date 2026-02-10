<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    // Ini agar semua kolom bisa diisi (mass assignment)
    protected $guarded = [];

    // Relasi: Satu Kategori punya banyak Alat
    public function tools()
    {
        return $this->hasMany(Tool::class);
    }
}