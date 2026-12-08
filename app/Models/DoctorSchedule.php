<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_jadwal';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    public function doctor() {
        return $this->belongsTo(Doctor::class, 'id_dokter', 'id_dokter');
    }
}
