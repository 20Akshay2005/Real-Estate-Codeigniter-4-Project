<?php
namespace App\Models;
use CodeIgniter\Model;

class FloorModel extends Model{
    protected $table = 'floor_plan';
    protected $primaryKey = 'floor_plan_id';
    protected $allowedFields = [
        'floor_plan_id',
        'property_id',
        'floor_plan_img',
        'floor_plan_name',
        'created_at',
    ];
}