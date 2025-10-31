<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'project_name', 'status'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
