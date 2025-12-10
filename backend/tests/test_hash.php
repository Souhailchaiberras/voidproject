<?php
// tests/test_hash.php

require __DIR__ . '/../vendor/autoload.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Capsule\Manager as DB;

// Bootstrap minimal Laravel pour Tinker-less test
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "== Test hash password ==\n";

// Supprime l'utilisateur test s'il existe déjà
$existingUser = User::where('email', 'test@example.com')->first();
if ($existingUser) {
    $existingUser->delete();
    echo "Utilisateur test existant supprimé.\n";
}

// Crée un nouvel utilisateur
$user = new User();
$user->name = 'Test User';
$user->email = 'test@example.com';
// Le mutator va hash automatiquement le mot de passe
$user->password = 'secret123';
$user->save();

echo "Utilisateur créé avec mot de passe hashé : " . $user->password . "\n";

// Vérifie que le mot de passe correspond au hash
if (Hash::check('secret123', $user->password)) {
    echo "✅ Test réussi : mot de passe hashé correctement.\n";
} else {
    echo "❌ Test échoué : mot de passe non hashé correctement.\n";
}

// Vérifie que Hash::check échoue pour un mot de passe incorrect
if (!Hash::check('wrongpassword', $user->password)) {
    echo "✅ Mot de passe incorrect rejeté correctement.\n";
} else {
    echo "❌ Problème : mot de passe incorrect accepté !\n";
}
