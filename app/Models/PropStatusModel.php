<?php
namespace App\Models;
use CodeIgniter\Model;

class PropStatusModel extends Model{
    protected $table = 'property_status';
    protected $primaryKey = 'prop_status_id';
    protected $allowedFields = [
        'prop_status_id',
        'prop_status_name',
        'prop_status_slug',
        'prop_status_status',
        'created_at',
    ];
}