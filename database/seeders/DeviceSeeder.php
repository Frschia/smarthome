<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    public function run()
    {
        $names = ['Lampu Ruang Tamu', 'Lampu Ruang Keluarga', 'Kipas', 'TV', 'AC', 'JetPump'];

        foreach ($names as $n) {
            Device::create([
                'label' => $n,
                'status' => 0
            ]);
        }
    }
}
