<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = ['name', 'license_number', 'phone'];

    public function buses()
    {
        return $this->hasMany(Bus::class);
    }
}
