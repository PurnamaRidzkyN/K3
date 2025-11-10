<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class HazardReport extends Model
{
    use HasFactory;

    protected $table = 'hazard_report';
    protected $primaryKey = 'hazard_id';
    protected $fillable = [
        'employee_id',
        'hazard_title',
        'hazard_description',
        'probability_accident',
        'risk_level',
        'recommendation',
        'report_date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }
}
