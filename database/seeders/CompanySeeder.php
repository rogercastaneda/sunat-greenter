<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'razon_social' => 'Mi Empresa',
            'ruc' => '12345678901',
            'direccion' => 'Av. Siempre Viva 123',
            'sol_user' => 'mi_usuario_sol',
            'sol_pass' => 'mi_contraseña_sol',
            'certificate_path' => 'certificates/company.pem',
            // 'api_client_id' => 'mi_client_id',
            // 'api_client_secret' => 'mi_client_secret',
        ]);
    }
}
