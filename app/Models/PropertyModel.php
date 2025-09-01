<?php
namespace App\Models;
use CodeIgniter\Model;

class PropertyModel extends Model{
    protected $table = 'property';
    protected $primaryKey = 'prop_id';
    protected $allowedFields = [
        'prop_id',
        'prop_name',
        'prop_slug',
        'prop_logo',
        'prop_type',
        'prop_img',
        'prop_status',
        'prop_tagline',
        'prop_price',
        'prop_area',
        'prop_location',
        'prop_rera',
        'prop_developer',
        'prop_configuration',
        'prop_sitplan',
        'prop_map',
        'prop_amenities',
        'prop_desc',
        'prop_price_list',
        'prop_location_advantage',
        'prop_key_feature',
        'prop_meta_title',
        'prop_meta_keyword',
        'prop_meta_desc',
        'prop_featured',
        'prop_active_status',
        'created_at',
    ];
}