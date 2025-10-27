<?php
/**
 * Script pour vérifier et afficher les limites PHP actuelles
 * Exécutez ce script via : php check_php_limits.php
 */

echo "=== VÉRIFICATION DES LIMITES PHP ===\n\n";

$limits = [
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'max_file_uploads' => ini_get('max_file_uploads'),
    'max_execution_time' => ini_get('max_execution_time'),
    'max_input_time' => ini_get('max_input_time'),
    'memory_limit' => ini_get('memory_limit'),
    'file_uploads' => ini_get('file_uploads') ? 'Activé' : 'Désactivé',
    'max_input_vars' => ini_get('max_input_vars'),
];

echo "Limites actuelles :\n";
foreach ($limits as $key => $value) {
    echo sprintf("%-20s : %s\n", $key, $value);
}

echo "\n=== RECOMMANDATIONS ===\n";
echo "Pour résoudre PostTooLargeException, configurez :\n";
echo "upload_max_filesize = 20M\n";
echo "post_max_size = 25M\n";
echo "max_file_uploads = 20\n";
echo "max_execution_time = 300\n";
echo "memory_limit = 256M\n";

echo "\n=== FICHIER PHP.INI ===\n";
$phpIniPath = php_ini_loaded_file();
if ($phpIniPath) {
    echo "Fichier php.ini trouvé : " . $phpIniPath . "\n";
} else {
    echo "Aucun fichier php.ini trouvé\n";
}

echo "\n=== FICHIER .HTACCESS ===\n";
$htaccessPath = __DIR__ . '/.htaccess';
if (file_exists($htaccessPath)) {
    echo "Fichier .htaccess trouvé : " . $htaccessPath . "\n";
    echo "Contenu :\n";
    echo file_get_contents($htaccessPath);
} else {
    echo "Fichier .htaccess non trouvé\n";
}

echo "\n=== SOLUTION TEMPORAIRE ===\n";
echo "Si vous ne pouvez pas modifier php.ini, ajoutez ceci au début de public/index.php :\n";
echo "ini_set('upload_max_filesize', '20M');\n";
echo "ini_set('post_max_size', '25M');\n";
echo "ini_set('max_file_uploads', '20');\n";
echo "ini_set('memory_limit', '256M');\n";
?>
