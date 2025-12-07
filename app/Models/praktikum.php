<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Praktikum extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BARIS INI ---
    // Ini memaksa Laravel membaca tabel 'praktikums' apapun nama filenya.
    protected $table = 'praktikums'; 
    // ---------------------------

    protected $fillable = [
        'nama', 'nbi', 'kelas', 'praktikum', 'sesi'
    ];
}