<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyChoose extends Model
{
    protected $table = 'whychoose'; // Ensure this matches your database table name
    protected $fillable = ['background_image', 'background_image_title', 'whychoose_title', 'whychoose_description', 'boxed_title'];
}
