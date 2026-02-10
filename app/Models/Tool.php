<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;
    protected $guarded = [];

    // Relasi: Alat milik satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu Alat bisa ada di banyak Peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
