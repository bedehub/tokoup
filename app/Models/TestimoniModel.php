<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimoniModel extends Model
{
    protected $table = 'testimoni';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'order_id',
        'game',
        'produk',
        'rating',
        'ulasan',
        'whatsapp',
        'created_at'
    ];
}
