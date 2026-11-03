<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Kreait\Firebase\Contract\Auth;
use App\Services\Firebase\FirestoreClient;

// ─── Crear/Restablecer administrador ─────────────────────────────────────────
Artisan::command('admin:create {email=admin@qomerlife.com} {password=Admin123456*!}', function ($email, $password) {
    $this->info("Creando o actualizando usuario admin: {$email}");

    $auth      = app(Auth::class);
    $firestore = app(FirestoreClient::class);

    try {
        $userRecord = $auth->getUserByEmail($email);
        $this->info("El usuario ya existe en Firebase Auth (UID: {$userRecord->uid}). Actualizando contraseña...");
        $auth->changeUserPassword($userRecord->uid, $password);
    } catch (\Kreait\Firebase\Exception\Auth\UserNotFound) {
        $userRecord = $auth->createUser([
            'email'         => $email,
            'password'      => $password,
            'displayName'   => 'Administrador Qomer',
            'emailVerified' => true,
        ]);
        $this->info("Usuario creado en Firebase Auth con UID: {$userRecord->uid}");
    } catch (\Throwable $e) {
        $this->error("Error en Firebase Auth: " . $e->getMessage());
        return 1;
    }

    try {
        $firestore->collection('users')->document($userRecord->uid)->set([
            'name'      => 'Administrador Qomer',
            'email'     => $email,
            'role'      => 'ADMIN',
            'status'    => 'ACTIVE',
            'createdAt' => new \DateTimeImmutable(),
            'lastLogin' => new \DateTimeImmutable(),
        ]);
        $this->info("Documento de usuario ADMIN registrado en Firestore [users/{$userRecord->uid}].");
    } catch (\Throwable $e) {
        $this->error("Error en Firestore: " . $e->getMessage());
        return 1;
    }

    $this->info("¡Credenciales listas!");
    $this->table(['Email', 'Password', 'Role'], [[$email, $password, 'ADMIN']]);
    return 0;
})->purpose('Crea o restablece un usuario Administrador en Firebase Auth y Firestore');

// ─── Poblar datos de demostración ────────────────────────────────────────────
Artisan::command('admin:list', function () {
    $firestore = app(FirestoreClient::class);
    $users = $firestore->collection('users')->documents();
    $rows = [];
    foreach ($users as $u) {
        if ($u->exists()) {
            $d = $u->data();
            $rows[] = [
                $u->id(),
                $d['name'] ?? '-',
                $d['email'] ?? '-',
                $d['role'] ?? 'USER',
                $d['status'] ?? 'ACTIVE'
            ];
        }
    }
    $this->table(['UID', 'Nombre', 'Email', 'Rol', 'Estado'], $rows);
})->purpose('Lista los usuarios registrados en Firestore');

Artisan::command('admin:seed-demo', function () {

    $this->info("Iniciando carga de datos de prueba en Firestore (3 por colección)...");
    $firestore = app(FirestoreClient::class);

    // 1. Users (3 usuarios de prueba)
    $users = [
        'user_carlos_mendoza' => [
            'name'            => 'Carlos Mendoza',
            'email'           => 'carlos.mendoza@universidad.edu.pe',
            'role'            => 'USER',
            'status'          => 'ACTIVE',
            'ecoPoints'       => 380,
            'ecoLevel'        => 2,
            'bottlesRecycled' => 18,
            'cansRecycled'    => 12,
            'createdAt'       => new \DateTimeImmutable('-10 days'),
            'lastLogin'       => new \DateTimeImmutable('-2 hours'),
        ],
        'user_valeria_salas' => [
            'name'            => 'Valeria Salas',
            'email'           => 'valeria.salas@universidad.edu.pe',
            'role'            => 'USER',
            'status'          => 'ACTIVE',
            'ecoPoints'       => 620,
            'ecoLevel'        => 3,
            'bottlesRecycled' => 35,
            'cansRecycled'    => 20,
            'createdAt'       => new \DateTimeImmutable('-20 days'),
            'lastLogin'       => new \DateTimeImmutable('-1 hour'),
        ],
        'user_diego_torres' => [
            'name'            => 'Diego Torres',
            'email'           => 'diego.torres@universidad.edu.pe',
            'role'            => 'SUPERVISOR',
            'status'          => 'ACTIVE',
            'ecoPoints'       => 150,
            'ecoLevel'        => 1,
            'bottlesRecycled' => 8,
            'cansRecycled'    => 5,
            'createdAt'       => new \DateTimeImmutable('-5 days'),
            'lastLogin'       => new \DateTimeImmutable('-4 hours'),
        ],
    ];

    foreach ($users as $uid => $data) {
        $firestore->collection('users')->document($uid)->set($data);
    }
    $this->info("  3 Usuarios registrados en [users]");

    // 2. Transactions (3 reciclajes)
    $transactions = [
        'tx_reciclaje_001' => [
            'token'              => 'tx_reciclaje_001',
            'machineId'          => 'MAQUINA_CAMPUS_CENTRAL',
            'material'           => 'PET',
            'cantidad'           => 5,
            'plasticBottlesCount' => 5,
            'aluminumCansCount'  => 0,
            'ecoPoints'          => 50,
            'userId'             => 'user_valeria_salas',
            'userName'           => 'Valeria Salas',
            'estado'             => 'USADA',
            'usado'              => true,
            'fechaCreacion'      => new \DateTimeImmutable('-2 hours'),
            'fechaExpiracion'    => new \DateTimeImmutable('-1 hour'),
            'fechaUso'           => new \DateTimeImmutable('-2 hours'),
        ],
        'tx_reciclaje_002' => [
            'token'              => 'tx_reciclaje_002',
            'machineId'          => 'MAQUINA_CAMPUS_CENTRAL',
            'material'           => 'ALUMINIO',
            'cantidad'           => 3,
            'plasticBottlesCount' => 0,
            'aluminumCansCount'  => 3,
            'ecoPoints'          => 45,
            'userId'             => 'user_carlos_mendoza',
            'userName'           => 'Carlos Mendoza',
            'estado'             => 'USADA',
            'usado'              => true,
            'fechaCreacion'      => new \DateTimeImmutable('-1 day'),
            'fechaExpiracion'    => new \DateTimeImmutable('-23 hours'),
            'fechaUso'           => new \DateTimeImmutable('-1 day'),
        ],
        'tx_reciclaje_003' => [
            'token'              => 'tx_reciclaje_003',
            'machineId'          => 'MAQUINA_BIBLIOTECA',
            'material'           => 'PET',
            'cantidad'           => 8,
            'plasticBottlesCount' => 8,
            'aluminumCansCount'  => 0,
            'ecoPoints'          => 80,
            'userId'             => 'user_diego_torres',
            'userName'           => 'Diego Torres',
            'estado'             => 'USADA',
            'usado'              => true,
            'fechaCreacion'      => new \DateTimeImmutable('-3 days'),
            'fechaExpiracion'    => new \DateTimeImmutable('-71 hours'),
            'fechaUso'           => new \DateTimeImmutable('-3 days'),
        ],
    ];

    foreach ($transactions as $id => $data) {
        $firestore->collection('transactions')->document($id)->set($data);
    }
    $this->info("  3 Transacciones registradas en [transactions]");

    // 3. Incentives (3 recompensas)
    $incentives = [
        'inc_cafe_organico' => [
            'id'                 => 'inc_cafe_organico',
            'title'              => 'Cafe Organico Universitario',
            'description'        => 'Un cafe pasado artesanal de comercio justo en la cafeteria central.',
            'ecoPointsRequired'  => 100,
            'category'           => 'Cafeteria',
            'availableQuantity'  => 50,
            'isAvailable'        => true,
            'imageUrl'           => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600&auto=format&fit=crop&q=80',
        ],
        'inc_bono_impresiones' => [
            'id'                 => 'inc_bono_impresiones',
            'title'              => 'Bono de Impresiones (25 Hojas)',
            'description'        => 'Bono para imprimir tus trabajos academicos en el centro de fotocopiado.',
            'ecoPointsRequired'  => 150,
            'category'           => 'Academico',
            'availableQuantity'  => 100,
            'isAvailable'        => true,
            'imageUrl'           => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&auto=format&fit=crop&q=80',
        ],
        'inc_termo_ecologico' => [
            'id'                 => 'inc_termo_ecologico',
            'title'              => 'Termo Ecologico Qomer Life',
            'description'        => 'Termo de acero inoxidable de 500ml con aislamiento termico y logo del proyecto.',
            'ecoPointsRequired'  => 450,
            'category'           => 'Merchandising',
            'availableQuantity'  => 30,
            'isAvailable'        => true,
            'imageUrl'           => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=600&auto=format&fit=crop&q=80',
        ],
    ];

    foreach ($incentives as $id => $data) {
        $firestore->collection('incentives')->document($id)->set($data);
    }
    $this->info("  3 Recompensas registradas en [incentives]");

    // 4. Redemptions (3 canjes)
    $now = time();
    $redemptions = [
        'red_canje_001' => [
            'id'             => 'red_canje_001',
            'redemptionCode' => 'QOMER-884192',
            'incentiveId'    => 'inc_cafe_organico',
            'incentiveTitle' => 'Cafe Organico Universitario',
            'pointsSpent'    => 100,
            'userId'         => 'user_valeria_salas',
            'userName'       => 'Valeria Salas',
            'status'         => 'COMPLETED',
            'fechaCanje'     => new \DateTimeImmutable('-1 day'),
            'timestamp'      => ($now - 86400) * 1000,
        ],
        'red_canje_002' => [
            'id'             => 'red_canje_002',
            'redemptionCode' => 'QOMER-310495',
            'incentiveId'    => 'inc_bono_impresiones',
            'incentiveTitle' => 'Bono de Impresiones (25 Hojas)',
            'pointsSpent'    => 150,
            'userId'         => 'user_carlos_mendoza',
            'userName'       => 'Carlos Mendoza',
            'status'         => 'PENDING',
            'fechaCanje'     => new \DateTimeImmutable('-3 hours'),
            'timestamp'      => ($now - 10800) * 1000,
        ],
        'red_canje_003' => [
            'id'             => 'red_canje_003',
            'redemptionCode' => 'QOMER-729104',
            'incentiveId'    => 'inc_termo_ecologico',
            'incentiveTitle' => 'Termo Ecologico Qomer Life',
            'pointsSpent'    => 450,
            'userId'         => 'user_valeria_salas',
            'userName'       => 'Valeria Salas',
            'status'         => 'COMPLETED',
            'fechaCanje'     => new \DateTimeImmutable('-2 days'),
            'timestamp'      => ($now - 172800) * 1000,
        ],
    ];

    foreach ($redemptions as $id => $data) {
        $firestore->collection('redemptions')->document($id)->set($data);
    }
    $this->info("  3 Canjes registrados en [redemptions]");

    // 5. Settings (configuracion general)
    $firestore->collection('settings')->document('general')->set([
        'pointsPerBottle'     => 10,
        'pointsPerCan'        => 15,
        'dailyPointsLimit'    => 300,
        'maintenanceMode'     => false,
        'activeMachinesCount' => 2,
        'appName'             => 'Qomer Life',
    ], ['merge' => true]);
    $this->info("  Configuracion general registrada en [settings/general]");

    // 6. Audit Logs (bitacora)
    $auditLogs = [
        'log_001' => [
            'action'      => 'SYSTEM_INIT',
            'description' => 'Sistema inicializado en ambiente de demostracion',
            'userId'      => 'admin',
            'performedBy' => ['name' => 'Sistema', 'email' => 'admin@qomerlife.com'],
            'timestamp'   => new \DateTimeImmutable('-1 day'),
        ],
        'log_002' => [
            'action'      => 'CREATE_INCENTIVE',
            'description' => 'Incentivo creado: Termo Ecologico Qomer Life',
            'userId'      => 'admin',
            'performedBy' => ['name' => 'Administrador Qomer', 'email' => 'admin@qomerlife.com'],
            'timestamp'   => new \DateTimeImmutable('-5 hours'),
        ],
        'log_003' => [
            'action'      => 'LOGIN_ADMIN',
            'description' => 'Inicio de sesion exitoso desde el panel web administrativo',
            'userId'      => 'admin@qomerlife.com',
            'performedBy' => ['name' => 'Administrador Qomer', 'email' => 'admin@qomerlife.com'],
            'timestamp'   => new \DateTimeImmutable('-10 minutes'),
        ],
    ];

    foreach ($auditLogs as $id => $data) {
        $firestore->collection('audit_logs')->document($id)->set($data);
    }
    $this->info("  3 Registros de auditoria en [audit_logs]");

    $this->newLine();
    $this->info("Todas las colecciones quedaron pobladas con datos de demostracion!");
    return 0;
})->purpose('Puebla Firestore con 3 registros de prueba por coleccion para pruebas visuales');
