<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $table = 'menus'; // pastikan nama tabel di DB
    // Primary key sesuai permintaan
    protected $primaryKey = 'id_menu';

    // Fields yang bisa diisi massal
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'status',
        'image',
    ];
}
