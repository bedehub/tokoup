<?php

namespace App\Models;

use CodeIgniter\Model;

class ResellerLevelModel extends Model
{
    protected $table = 'reseller_levels';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'price', 'old_price', 'duration', 'description', 'icon_url', 'is_featured'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
