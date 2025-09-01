<?php
namespace App\Models;
use CodeIgniter\Model;

class GalleryModel extends Model{
    protected $table = 'gallery';
    protected $primaryKey = 'gallery_id';
    protected $allowedFields = [
        'gallery_id',
        'property_id',
        'property_gallery',
        'created_at',
    ];
}