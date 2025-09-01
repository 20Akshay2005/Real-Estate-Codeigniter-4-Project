<?php
namespace App\Models;
use CodeIgniter\Model;

class PropSpecModel extends Model{
    protected $table = 'property_specifications';
    protected $primaryKey = 'prop_specification_id';
    protected $allowedFields = [
        'prop_specification_id',
        'prop_specification_name',
        'prop_specification_slug',
        'prop_specification_img',
        'prop_specification_status',
        'created_at',
    ];
}