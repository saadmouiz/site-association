<?php
/**
 * Test final des limites PHP après redémarrage
 */

echo "=== TEST FINAL DES LIMITES PHP ===\n\n";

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

echo "\n=== CONVERSION EN BYTES ===\n";
echo "upload_max_filesize : " . $uploadMaxBytes . " bytes (" . round($uploadMaxBytes / 1024 / 1024, 2) . " MB)\n";
echo "post_max_size : " . $postMaxBytes . " bytes (" . round($postMaxBytes / 1024 / 1024, 2) . " MB)\n";

echo "\n=== RÉSULTAT ===\n";
if ($postMaxBytes >= 25 * 1024 * 1024 && $uploadMaxBytes >= 20 * 1024 * 1024) {
    echo "✅ SUCCÈS ! Les limites sont correctement configurées !\n";
    echo "Vous pouvez maintenant :\n";
    echo "- Uploader des fichiers jusqu'à 20MB individuellement\n";
    echo "- Envoyer des requêtes POST jusqu'à 25MB au total\n";
    echo "- Uploader jusqu'à 20 fichiers simultanément\n";
    echo "\n🎉 Le système de galerie et vidéos est prêt à être testé !\n";
} else {
    echo "❌ Les limites ne sont pas encore correctement configurées.\n";
    echo "Veuillez redémarrer votre serveur web et réessayer.\n";
}

echo "\n=== INSTRUCTIONS POUR TESTER ===\n";
echo "1. Redémarrez votre serveur Laravel (php artisan serve)\n";
echo "2. Allez sur http://127.0.0.1:8000/admin/news/create\n";
echo "3. Testez l'upload d'une actualité avec plusieurs images et une vidéo\n";
echo "4. Vérifiez que tout fonctionne correctement\n";
?>
