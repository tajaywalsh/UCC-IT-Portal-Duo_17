<?php

/**
 * Source-file documentation:
 * app/Models/Course.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Implements the Course class used by this application.
 */
class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'credits',
        'prerequisites',
        'description',
    ];
}
