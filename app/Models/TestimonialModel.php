<?php
namespace App\Models;
use CodeIgniter\Model;

class TestimonialModel extends Model{
    protected $table = 'testimonial';
    protected $primaryKey = 'test_id ';
    protected $allowedFields = [
        'test_id',
        'test_name',
        'test_img',
        'test_content',
        'test_status',
    ];
}