<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_dokter';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    public function schedules() {
        return $this->hasMany(DoctorSchedule::class, 'id_dokter', 'id_dokter');
    }
}
