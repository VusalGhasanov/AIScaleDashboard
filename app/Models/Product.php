<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['company_id', 'name', 'description', 'image_path'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
