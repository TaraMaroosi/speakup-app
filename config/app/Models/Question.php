<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casta = [
        'options' => 'json'
    ];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
