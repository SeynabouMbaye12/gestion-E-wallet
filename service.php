<?php

require_once "validator.php";

$telephone = readline("Téléphone : ");
$nom = readline("Nom : ");
$solde = readline("Solde initial : ");
$codeSecret = readline("Code secret : ");

$erreurs = validerWallet($telephone, $nom, $solde, $codeSecret);

if (empty($erreurs)) {
    echo "Validation réussie.\n";
} else {
    echo "Erreurs :\n";
    foreach ($erreurs as $erreur) {
        echo "- " . $erreur . "\n";
    }
}
?>