<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Incidencia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accesos = Area::create([
            'nombre' => 'Accesos y Cuentas',
            'descripcion' => 'Restablecimiento de contraseñas, permisos, cuentas institucionales y bloqueos',
        ]);
        $hardware = Area::create([
            'nombre' => 'Hardware y Equipos',
            'descripcion' => 'Fallas físicas en PC, laptops, impresoras, proyectores y periféricos',
        ]);
        $redes = Area::create([
            'nombre' => 'Redes y Conectividad',
            'descripcion' => 'Problemas de Wi-Fi, cableado estructurado, internet, VPN y direccionamiento IP',
        ]);
        $software = Area::create([
            'nombre' => 'Software y Aplicaciones',
            'descripcion' => 'Instalación y errores en sistemas académicos, Office, IDEs y navegadores',
        ]);

        $password = Hash::make('password');

        $sol1 = User::create([
            'name' => 'Carlos Mendoza (Solicitante A)',
            'email' => 'solicitante@iestp.edu.pe',
            'password' => $password,
            'rol' => 'solicitante',
        ]);

        User::create([
            'name' => 'María Torres (Solicitante B)',
            'email' => 'solicitante2@iestp.edu.pe',
            'password' => $password,
            'rol' => 'solicitante',
        ]);

        User::create([
            'name' => 'Luis Paredes (Agente Mesa Ayuda)',
            'email' => 'agente@iestp.edu.pe',
            'password' => $password,
            'rol' => 'agente',
        ]);

        User::create([
            'name' => 'Ana Quispe (Técnico Accesos)',
            'email' => 'tec.accesos@iestp.edu.pe',
            'password' => $password,
            'rol' => 'tecnico',
            'area_id' => $accesos->id,
        ]);

        User::create([
            'name' => 'Jorge Huamán (Técnico Hardware)',
            'email' => 'tec.hardware@iestp.edu.pe',
            'password' => $password,
            'rol' => 'tecnico',
            'area_id' => $hardware->id,
        ]);

        $tecRedes = User::create([
            'name' => 'Pedro Salazar (Técnico Redes)',
            'email' => 'tec.redes@iestp.edu.pe',
            'password' => $password,
            'rol' => 'tecnico',
            'area_id' => $redes->id,
        ]);

        User::create([
            'name' => 'Elena Rojas (Técnico Software)',
            'email' => 'tec.software@iestp.edu.pe',
            'password' => $password,
            'rol' => 'tecnico',
            'area_id' => $software->id,
        ]);

        User::create([
            'name' => 'Joao Chuquichanca (Administrador)',
            'email' => 'admin@iestp.edu.pe',
            'password' => $password,
            'rol' => 'admin',
        ]);

        Incidencia::create([
            'codigo' => 'INC-2026-000',
            'user_id' => $sol1->id,
            'area_id' => $redes->id,
            'tecnico_id' => $tecRedes->id,
            'asunto' => 'Corte de enlace Wi-Fi en Laboratorio 1',
            'descripcion' => 'Los equipos del laboratorio 1 perdieron conectividad inalámbrica durante la clase.',
            'estado' => 'Resuelta',
            'confianza_nlp' => 0.8920,
            'clasificacion_automatica' => true,
            'solucion' => 'Se reinició el Access Point del pabellón B y se renovó concesión DHCP.',
            'created_at' => now()->subMinutes(20),
            'fecha_asignacion' => now()->subMinutes(20),
            'fecha_primera_atencion' => now()->subMinutes(12),
            'fecha_resolucion' => now()->subMinutes(3),
        ]);
    }
}
