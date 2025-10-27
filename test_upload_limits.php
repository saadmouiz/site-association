<?php
/**
 * Script de test pour vérifier les nouvelles limites d'upload
 * Exécutez ce script via : php test_upload_limits.php
 */

// Inclure les mêmes limites que dans index.php
ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '25M');
ini_set('max_file_uploads', '20');
ini_set('max_execution_time', '300');
ini_set('max_input_time', '300');
ini_set('memory_limit', '256M');
ini_set('max_input_vars', '3000');

echo "=== TEST DES NOUVELLES LIMITES PHP ===\n\n";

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

echo "Nouvelles limites après ini_set() :\n";
foreach ($limits as $key => $value) {
    echo sprintf("%-20s : %s\n", $key, $value);
}

echo "\n=== CONVERSION EN BYTES ===\n";

function parseSize($size) {
    $unit = preg_replace('/[^bkmgtpezy]/i', '', $size);
    $size = preg_replace('/[^0-9\.]/', '', $size);
    
    if ($unit) {
        return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
    }
    
    return round($size);
}

$uploadMaxBytes = parseSize(ini_get('upload_max_filesize'));
$postMaxBytes = parseSize(ini_get('post_max_size'));

echo "upload_max_filesize : " . $uploadMaxBytes . " bytes (" . round($uploadMaxBytes / 1024 / 1024, 2) . " MB)\n";
echo "post_max_size : " . $postMaxBytes . " bytes (" . round($postMaxBytes / 1024 / 1024, 2) . " MB)\n";

echo "\n=== RÉSULTAT ===\n";
if ($postMaxBytes >= 25 * 1024 * 1024) {
    echo "✅ Les limites sont correctement configurées !\n";
    echo "Vous pouvez maintenant uploader des fichiers jusqu'à 20MB individuellement\n";
    echo "et des requêtes POST jusqu'à 25MB au total.\n";
} else {
    echo "❌ Les limites ne sont pas correctement configurées.\n";
    echo "Vérifiez que le fichier public/index.php contient les bonnes directives ini_set().\n";
}

echo "\n=== INSTRUCTIONS ===\n";
echo "1. Redémarrez votre serveur de développement Laravel\n";
echo "2. Testez l'upload d'actualités avec plusieurs images\n";
echo "3. Si le problème persiste, modifiez directement le fichier php.ini\n";
?>
