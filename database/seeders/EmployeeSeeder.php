<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\Salary;
use Carbon\carbon;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //  -- Jabatan yang tersedia --
        $jabatans = Jabatan::insert([
            ['nama_jabatan' => 'Manager', 'created_at' =>now(), 'updated_at' => now()],
            ['nama_jabatan' => 'Chief', 'created_at' =>now(), 'updated_at' => now()],
            ['nama_jabatan' => 'Supervisor','created_at' =>now(), 'updated_at' => now()],
            ['nama_jabatan'=>'Staff', 'created_at' =>now(), 'updated_at' => now()],           
        ]);

        // -- Setting Employee --
        $employee = Employee::factory()
            ->count(50)
            ->state(['status' => 'aktif'])
            ->create([
                'department_id' => null,
            ]);

        // -- Pilih employee jadi manager --
        $managers = $employee->take(3);

        //  -- default departement --
        $departments = collect([
            ['nama_department' => 'IT', 'manajer' => $managers[0]],
            ['nama_department' => 'HRD', 'manajer' => $managers[1]],
            ['nama_department' => 'Keuangan', 'manajer' => $managers[2]],
        ])->map(function ($item){
            return Department::create([
                'nama_department'=>$item['nama_department'],
                'manajer_id'=>$item['manajer']->id,
                'manajer_mulai'=>now(),
            ]);
        });

        // buat attendance dan salary
        forEach( $employee as $emp){
            for($i = 0; $i < 5; $i++){
                Attendance::create([
                    'karyawan_id' => $emp->id,
                    'tanggal' => Carbon::now()->subDays($i)->format('Y-m-d'),
                    'waktu_masuk' => '08:00:00',
                    'waktu_keluar' => '16:00:00',
                    'status_absensi' => 'izin',
                ]);
            }

            // Salary
            $gajiPokok = fake()->numberBetween(3000000, 8000000);
            $tunjangan = fake()->numberBetween(500000, 1500000);
            $potongan = fake()->numberBetween(0, 500000);
            $total = $gajiPokok + $tunjangan - $potongan;

            Salary::create([
                'karyawan_id' => $emp->id,
                'bulan' => Carbon::now()->format('F Y'),
                'gaji_pokok' => $gajiPokok,
                'tunjangan' => $tunjangan,
                'potongan' => $potongan,
                'total_gaji' => $total,
            ]);
        }

    }
}
