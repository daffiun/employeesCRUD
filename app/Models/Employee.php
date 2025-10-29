<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'email',
        'tanggal_lahir',
        'alamat',
        'tanggal_masuk',
        'department_id',
        'jabatan_id',
        'status',
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'karyawan_id');
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class, 'karyawan_id');
    }
}
