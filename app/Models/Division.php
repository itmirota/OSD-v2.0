<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $table = 'divisions';

    protected $fillable = [
        'name',
        'departement_id',
        'description'
    ];

    public function departement()
    {
        return $this->belongsTo(departement::class, 'departement_id');
    }

    public function sections()
    {
        return $this->hasMany(section::class);
    }
}
