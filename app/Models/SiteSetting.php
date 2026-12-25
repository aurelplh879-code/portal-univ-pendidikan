<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    public const TYPES = ['text', 'textarea', 'image'];

    protected $fillable = ['key', 'label', 'value', 'type'];
}
