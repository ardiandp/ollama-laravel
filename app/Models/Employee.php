<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'employee_code',
    'department_id',
    'name',
    'email',
    'phone',
    'gender',
    'address',
    'position',
    'employment_status',
    'salary',
    'join_date',
])]
class Employee extends Model
{
    use HasFactory;

    /**
     * Get the department that owns the employee.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
