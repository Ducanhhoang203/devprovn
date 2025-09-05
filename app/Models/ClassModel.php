<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'id';
    protected $fillable = [
        'class_name',
        'class_price',
        'class_image',
        'class_desc',
        'class_content',
        'class_cate',
        'class_status',
    ];
}
