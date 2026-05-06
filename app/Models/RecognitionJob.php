<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecognitionJob extends Model
{
    protected $fillable = ['company_id', 'image_path', 'weight', 'status', 'result', 'vast_instance_id'];

    protected $casts = [
        'result' => 'array',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
