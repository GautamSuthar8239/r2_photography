<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'info@r2photography.in')->first();
$user->password = bcrypt('8467@R2PhotographY@admin');
$user->save();
echo "Password changed successfully!";
