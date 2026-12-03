<?php

/**
 * Source-file documentation:
 * app/Models/Message.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Implements the Message class used by this application.
 */
class Message extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
    ];
}
