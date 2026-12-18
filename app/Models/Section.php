<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $table = 'sections';

    protected $fillable = [
        'name',
        'division_id',
        'description'
    ];

    public function division()
    {
        return $this->belongsTo(division::class, 'division_id');
    }

    public function employee()
    {
        return $this->hasMany(Employee::class);
    }
}
