<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_komentar';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
}
