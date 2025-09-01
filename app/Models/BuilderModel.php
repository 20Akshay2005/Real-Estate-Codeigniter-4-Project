<?php
namespace App\Models;
use CodeIgniter\Model;

class BuilderModel extends Model{
    protected $table = 'builders';
    protected $primaryKey = 'builder_id';
    protected $allowedFields = [
        'builder_id',
        'builder_name',
        'builder_slug',
        'builder_img',
        'builder_meta_title',
        'builder_meta_desc',
        'builder_status',
    ];
}