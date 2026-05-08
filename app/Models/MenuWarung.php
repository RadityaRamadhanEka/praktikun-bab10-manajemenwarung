<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuWarung extends Model
{
    use HasFactory;

    /**
     * White-listing atribut untuk mencegah Mass Assignment Vulnerability.
     */
    protected $fillable = [
        'nama_makanan',
        'kategori',
        'stok',
        'harga',
    ];
}