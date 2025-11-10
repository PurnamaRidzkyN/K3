<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';
    protected $primaryKey = 'employee_id';
    protected $fillable = ['name', 'department', 'email'];

    public function hazards()
    {
        return $this->hasMany(HazardReport::class, 'employee_id', 'employee_id');
    }
}
