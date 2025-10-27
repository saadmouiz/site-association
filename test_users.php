<?php
/**
 * Test simple pour vérifier la gestion des utilisateurs
 */

echo "=== TEST DE LA GESTION DES UTILISATEURS ===\n\n";

// Test de la route admin.users.index
$url = 'http://127.0.0.1:8000/admin/users';
echo "Test de l'URL : $url\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP : $httpCode\n";

if ($httpCode == 200) {
    echo "✅ La page des utilisateurs est accessible\n";
} elseif ($httpCode == 302) {
    echo "⚠️  Redirection détectée (probablement vers la page de connexion)\n";
} else {
    echo "❌ Erreur : Code HTTP $httpCode\n";
}

echo "\n=== INSTRUCTIONS ===\n";
echo "1. Allez sur http://127.0.0.1:8000/admin/users\n";
echo "2. Connectez-vous si nécessaire\n";
echo "3. Vérifiez que la page des utilisateurs s'affiche correctement\n";
echo "4. Testez les boutons d'actions (voir, modifier, supprimer)\n";
?>
