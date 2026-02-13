<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelTest extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casta = [
        'options' => 'json'
    ];
}
