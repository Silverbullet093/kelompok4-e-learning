<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $kelas = collect([
            '1B TMJ',
            '1D TKJ'
        ]);

        $kelas->each(function($item){
            Kelas::create(['kd_kelas' => $item]);
        });



    }
}
