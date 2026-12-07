<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
