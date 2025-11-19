<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\antivirus;
use App\Models\departamento;
use App\Models\Empleado;
use App\Models\marca;
#use App\Models\sistemaOpeartivo;
use App\Models\SistemaOperativo;
use App\Models\User;
use App\Models\TipoEquipo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call(RoleSeeder::class);
        

        User::create([
            'name'=>'Administrador',
            'email'=>'admin@admin.com',
            'password'=>Hash::make('1234')
        ])->assignRole('ADMINISTRADOR');

        User::create([
            'name'=>'tecnico',
            'email'=>'tecnico@tec.com',
            'password'=>Hash::make('1234')
        ])->assignRole('TECNICO');


        Empleado::create([
            'user_id'=>'1',
            'nombres'=>'Edgardo Antonio',
            'apellidos'=>'Flores Bernabe',
            'dui'=>'00000000-0',
            'sexo'=>'Masculino',
            'telefono'=>'00000000',
            'fecha_nacimiento'=>'1993/09/16',      
        ]);
        Empleado::create([
            'user_id'=>'2',
            'nombres'=>'Carlos',
            'apellidos'=>'Flores Bernabe',
            'dui'=>'00000100-0',
            'sexo'=>'Masculino',
            'telefono'=>'00000000',
            'fecha_nacimiento'=>'1998/09/16',      
        ]);

        marca::create(['nombre'=>'HP',]);
        marca::create(['nombre'=>'Dell',]);
        marca::create(['nombre'=>'Lenovo',]);
        marca::create(['nombre'=>'ASUS',]);
        marca::create(['nombre'=>'Acer',]);
        marca::create(['nombre'=>'Apple',]);
        marca::create(['nombre'=>'MSI',]);
        marca::create(['nombre'=>'Toshiba',]);
        marca::create(['nombre'=>'Dell EMC',]);
        marca::create(['nombre'=>'HPE ',]);
        marca::create(['nombre'=>'Supermicro',]);
        marca::create(['nombre'=>'Cisco UCS',]);
        marca::create(['nombre'=>'APC ',]);
        marca::create(['nombre'=>'Tripp Lite',]);
        marca::create(['nombre'=>'CyberPower',]);
        marca::create(['nombre'=>'Eaton',]);
        marca::create(['nombre'=>'Forza',]);
        marca::create(['nombre'=>'Xtech',]);
        marca::create(['nombre'=>'Liebert',]);
        marca::create(['nombre'=>'Belkin',]);
        marca::create(['nombre'=>'Steren',]);
        marca::create(['nombre'=>'CDP',]);
        marca::create(['nombre'=>'Nexxt',]);
        marca::create(['nombre'=>'Ubiquiti',]);
        marca::create(['nombre'=>'TP-Link,',]);
        marca::create(['nombre'=>'Mikrotik',]);
        marca::create(['nombre'=>'Linksys',]);
        marca::create(['nombre'=>'D-Link',]);
        marca::create(['nombre'=>'Netgear',]);
        marca::create(['nombre'=>'Juniper',]);
        marca::create(['nombre'=>'Samsung',]);
        marca::create(['nombre'=>'BenQ',]);
        marca::create(['nombre'=>'LG',]);
        marca::create(['nombre'=>'Epson',]);
        marca::create(['nombre'=>'Canon',]);
        marca::create(['nombre'=>'Lexmark',]);
        marca::create(['nombre'=>'Ricoh',]);
        marca::create(['nombre'=>'Xerox',]);
        marca::create(['nombre'=>'Kyocera',]);
        marca::create(['nombre'=>'OKI',]);
        marca::create(['nombre'=>'Sharp',]);
        marca::create(['nombre'=>'Zebra',]);
        marca::create(['nombre'=>'TSC',]);
        marca::create(['nombre'=>'Honeywell',]);
        marca::create(['nombre'=>'Xiaomi',]);
        marca::create(['nombre'=>'Huawei',]);
        marca::create(['nombre'=>'OPPO',]);
        marca::create(['nombre'=>'vivo',]);
        marca::create(['nombre'=>'realme',]);
        marca::create(['nombre'=>'OnePlus',]);
        marca::create(['nombre'=>'Motorola',]);
        marca::create(['nombre'=>'Google',]);
        marca::create(['nombre'=>'Sony',]);
        marca::create(['nombre'=>'Infinix',]);
        marca::create(['nombre'=>'Honor',]);
        marca::create(['nombre'=>'Alcatel',]);
        marca::create(['nombre'=>'N/A',]);

        ///////////////////tipo equipos///////////
        TipoEquipo::create([ 'tipo_equipo'=>'Laptop',]);
        TipoEquipo::create([ 'tipo_equipo'=>'Computadora',]);
        TipoEquipo::create([ 'tipo_equipo'=>'Tablet', ]);
        TipoEquipo::create(['tipo_equipo'=>'Impresor', ]);
        TipoEquipo::create([ 'tipo_equipo'=>'UPS',     ]);
        TipoEquipo::create([ 'tipo_equipo'=>'Switch 5 puertos', ]);
        TipoEquipo::create([ 'tipo_equipo'=>'Switch 8 puertos', ]);
        TipoEquipo::create([ 'tipo_equipo'=>'Switch 24 puertos',]);
        TipoEquipo::create(['tipo_equipo'=>'Switch 48 puertos', ]);
        TipoEquipo::create(['tipo_equipo'=>'AP', ]);
        TipoEquipo::create(['tipo_equipo'=>'Servidor', ]);

        /////////////////sitema operativo////////////
        SistemaOperativo::create(['nombre_sistema'=>'Windows 11']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows 10']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows 8']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows 7']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows Vista']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows XP']);
        SistemaOperativo::create(['nombre_sistema'=>'macOS Sonoma']);
        SistemaOperativo::create(['nombre_sistema'=>'Arch Linux']);
        SistemaOperativo::create(['nombre_sistema'=>'Debian']);
        SistemaOperativo::create(['nombre_sistema'=>'Fedora']);
        SistemaOperativo::create(['nombre_sistema'=>'Linux Mint']);
        SistemaOperativo::create(['nombre_sistema'=>'elementary OS']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 9']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 10']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 11']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 12']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 13']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 14']);
        SistemaOperativo::create(['nombre_sistema'=>'Android 15']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 4']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 5']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 6']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 7']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 8']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 9']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 10']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 11']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 12']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 13']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 14']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 15']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 16']);
        SistemaOperativo::create(['nombre_sistema'=>'iOS 17']);
        SistemaOperativo::create(['nombre_sistema'=>'iPadOS']);
        SistemaOperativo::create(['nombre_sistema'=>'Raspberry Pi OS']);
        SistemaOperativo::create(['nombre_sistema'=>'Qubes OS']);
        SistemaOperativo::create(['nombre_sistema'=>'ChromeOS']);
        SistemaOperativo::create(['nombre_sistema'=>'Ubuntu Server']);
        SistemaOperativo::create(['nombre_sistema'=>'CentOS Stream']);
        SistemaOperativo::create(['nombre_sistema'=>'Debian Server']);
        SistemaOperativo::create(['nombre_sistema'=>'HarmonyOS']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows Server 2019']);
        SistemaOperativo::create(['nombre_sistema'=>'Windows Server 2022']);
        SistemaOperativo::create(['nombre_sistema'=>'N/A']);

        departamento::create(['nombre'=>'Direccion', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Subdireccion', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Consejo Estrategico de gestion', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Gestion Estategico de Proyectos Hospitalarios', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Oficina de cumplimiento', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad Finaciera Institucional', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Compras Publicas', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Gestion de Suministros Medicos', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Servicios de Farmacia', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Almacenes', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Bienestar Magisterial', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Auditoria Interna', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Comunicaciones', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Asesoria Juridica', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Planicicacion', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad Organizativa de la Calidad', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Epidemiologia y Vigilancia de la Salud', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Enlace', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Estaditicas y Documentos Medicos', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Area de Mejora Continua', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Comites', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad por el Derecho de la Salud', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Desarrollo Profecional', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Consejo Academico', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Recursos Humanos', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Centro de Atencion de Primera Infancia', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Clinica Empresarial', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Division Administrativa', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Informatica', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Mantenimiento', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Activo Fijo', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Servicios Generales', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Lavanderia', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Auxiliares de servicios', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Transporte', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Patologia', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Fisioterapia', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Laboratorio Clinico', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Alimentacion y Dietas', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Departamento de Radiologia e Imagenes', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Oficina de Educacion para la Salud', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Salud mental', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Consulta Especialidades', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Clinica de Atencion Integral', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad  Dialitica', 'tipo'=>'Administrativo',]);
        departamento::create(['nombre'=>'Unidad de Dolor y Cuidados Paliativos', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Unidad de Cuidados intermedios', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Unidad de Pie Diabetico', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Unidad de Emergencia', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Ortopedia', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Cirugia', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Pediatria', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Medicina Interna', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Triage', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Centro Quirurgico', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Servicio de Anestecia', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Arsenal y Central de Esterilizacion', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Gineco-obstetricia', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Unidad de Partos con Cariño', 'tipo'=>'Hospitalizacion',]);
        departamento::create(['nombre'=>'Departamento de Neonatologia', 'tipo'=>'Hospitalizacion',]);
       
        antivirus::create(['nombre' => 'Avast Free Antivirus']);
            Antivirus::create(['nombre' => 'AVG Antivirus Free']);
            Antivirus::create(['nombre' => 'Avira Free Security']);
            Antivirus::create(['nombre' => 'Bitdefender Total Security']);
            Antivirus::create(['nombre' => 'Kaspersky Plus']);
            Antivirus::create(['nombre' => 'Microsoft Defender Antivirus']);
            Antivirus::create(['nombre' => 'Norton 360']);
            Antivirus::create(['nombre' => 'ESET NOD32 Antivirus']);
            Antivirus::create(['nombre' => 'Malwarebytes Premium']);
            Antivirus::create(['nombre' => 'ClamAV']);
            Antivirus::create(['nombre' => 'Sophos Home Free']);
            Antivirus::create(['nombre' => 'Panda Free Antivirus']);
            Antivirus::create(['nombre' => 'Trend Micro Maximum Security']);
            Antivirus::create(['nombre' => 'McAfee Total Protection']);
            Antivirus::create(['nombre' => 'BullGuard Internet Security']);
            Antivirus::create(['nombre' => 'F-Secure SAFE']);
            Antivirus::create(['nombre' => 'ZoneAlarm Free Antivirus']);
            Antivirus::create(['nombre' => 'Comodo Antivirus']);
            Antivirus::create(['nombre' => 'CrowdStrike Falcon']);
            Antivirus::create(['nombre' => 'SentinelOne']);
            Antivirus::create(['nombre' => 'Bitdefender GravityZone']);
            Antivirus::create(['nombre' => 'Cisco AMP for Endpoints']);
       

    }
}
