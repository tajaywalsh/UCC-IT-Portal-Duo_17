<?php

/**
 * Source-file documentation:
 * app/Models/Staff.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Implements the Staff class used by this application.
 */
class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'name',
        'position',
        'phone',
        'email',
        'photo',
    ];
}
