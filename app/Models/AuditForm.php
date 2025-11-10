<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditForm extends Model
{
    use HasFactory;

    protected $table = 'audit_form';
    protected $primaryKey = 'audit_id';
    protected $fillable = [
        'hazard_id',
        'criteria_code',
        'finding_description',
        'gap_finding',
        'root_cause',
        'related_hazard',
        'action_plan',
        'process_owner',
        'due_date',
        'status',
        'remarks'
    ];

    public function hazard()
    {
        return $this->belongsTo(HazardReport::class, 'hazard_id', 'hazard_id');
    }
}
