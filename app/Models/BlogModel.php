<?php
namespace App\Models;
use CodeIgniter\Model;

class BlogModel extends Model{
    protected $table = 'blogs';
    protected $primaryKey = 'blog_id';
    protected $allowedFields = [
        'blog_id',
        'blog_name',
        'blog_slug',
        'blog_img',
        'blog_short_desc',
        'blog_desc',
        'blog_meta_title',
        'blog_meta_keyword',
        'blog_meta_desc',
        'created_at',
    ];
}