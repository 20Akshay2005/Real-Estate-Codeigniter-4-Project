<?php
namespace App\Models;
use CodeIgniter\Model;

class PropTypeModel extends Model{
    protected $table = 'property_types';
    protected $primaryKey = 'prop_type_id';
    protected $allowedFields = [
        'prop_type_id',
        'prop_type_name',
        'prop_type_slug',
        'prop_type_slug',
        'created_at',
    ];
}