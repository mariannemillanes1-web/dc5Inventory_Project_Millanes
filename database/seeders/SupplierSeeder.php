<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'name' => 'Tagbilaran TechSource Inc.',
            'email' => 'sales@techsource.ph',
            'phone' => '+63-2-8856-2300',
            'address' => '123 CPG Avenue, Tagbilaran City, Bohol 6300',
            'contact_person' => 'Ramon Villanueva'
        ]);

        Supplier::create([
            'name' => 'Panglao MegaHardware Depot',
            'email' => 'info@megahardware.com.ph',
            'phone' => '+63-2-8771-4500',
            'address' => '456 Alona Beach Road, Panglao, Bohol 6340',
            'contact_person' => 'Liza Fernandez'
        ]);

        Supplier::create([
            'name' => 'Carmen ElectroWorld Solutions',
            'email' => 'contact@electroworld.ph',
            'phone' => '+63-2-8123-6789',
            'address' => '789 Chocolate Hills Road, Carmen, Bohol 6319',
            'contact_person' => 'Junrey Caballero'
        ]);
    }
}
