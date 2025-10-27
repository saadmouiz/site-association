<?php
/**
 * Script pour modifier automatiquement le fichier php.ini
 * Exécutez ce script en tant qu'administrateur
 */

$phpIniPath = php_ini_loaded_file();

if (!$phpIniPath) {
    echo "❌ Fichier php.ini non trouvé\n";
    exit(1);
}

echo "Fichier php.ini trouvé : " . $phpIniPath . "\n";

// Vérifier si le fichier est accessible en écriture
if (!is_writable($phpIniPath)) {
    echo "❌ Le fichier php.ini n'est pas accessible en écriture\n";
    echo "Exécutez ce script en tant qu'administrateur\n";
    exit(1);
}

// Lire le contenu actuel
$content = file_get_contents($phpIniPath);

// Nouvelles valeurs à appliquer
$newValues = [
    'upload_max_filesize' => '20M',
    'post_max_size' => '25M',
    'max_file_uploads' => '20',
    'max_execution_time' => '300',
    'max_input_time' => '300',
    'memory_limit' => '256M',
    'max_input_vars' => '3000',
];

$changes = [];

foreach ($newValues as $key => $value) {
    $pattern = '/^' . preg_quote($key) . '\s*=\s*.*$/m';
    $replacement = $key . ' = ' . $value;
    
    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, $replacement, $content);
        $changes[] = "$key = $value";
    } else {
        // Ajouter la directive si elle n'existe pas
        $content .= "\n$replacement";
        $changes[] = "$key = $value (ajouté)";
    }
}

// Sauvegarder le fichier
if (file_put_contents($phpIniPath, $content)) {
    echo "✅ Fichier php.ini mis à jour avec succès\n\n";
    echo "Modifications apportées :\n";
    foreach ($changes as $change) {
        echo "- $change\n";
    }
    echo "\n⚠️  Redémarrez votre serveur web pour appliquer les changements\n";
} else {
    echo "❌ Erreur lors de la sauvegarde du fichier php.ini\n";
    exit(1);
}
?>
