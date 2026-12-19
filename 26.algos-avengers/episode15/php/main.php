<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\DoomMainframe;

echo "Connexion au mainframe de Doom...\n";

$result = DoomMainframe::crackDoomPassword('Avengers', 4);

if ($result->password !== '') {
    echo "🔓 Mot de passe trouvé : {$result->password} (en {$result->attempts} tentatives)\n";
} else {
    echo "Mot de passe introuvable dans les limites fixées ({$result->attempts} tentatives)\n";
}
