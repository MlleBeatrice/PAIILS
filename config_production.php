<?php
// config_production.php - Configuration pour l'hébergement InfinityFree
// Remplacez les valeurs par celles fournies par InfinityFree

// ⚠️ IMPORTANT : Remplacez ces valeurs après création de votre compte
$host = 'paiils.wuaze.com';        // Serveur MySQL InfinityFree
$dbname = '/home/vol11_5/infinityfree.com/if0_40027465';          // Votre nom de base de données
$username = 'if0_40027465';               // Votre nom d'utilisateur MySQL  
$password = '2pRTWpTEkMFo';  // Votre mot de passe MySQL

// Test de connexion
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion à la base de données réussie !<br>";
    echo "📊 Base de données : $dbname<br>";
    echo "🖥️ Serveur : $host<br>";
} catch (PDOException $e) {
    echo "❌ Erreur de connexion : " . $e->getMessage() . "<br>";
    echo "🔧 Vérifiez vos paramètres de connexion<br>";
}

// Configuration additionnelle pour InfinityFree
ini_set('max_execution_time', 30);        // Limite de temps
ini_set('memory_limit', '64M');           // Limite mémoire
error_reporting(E_ERROR | E_PARSE);       // Réduire les erreurs affichées

// URLs et chemins pour production
define('BASE_URL', 'https://votredomaine.infinityfreeapp.com');
define('SITE_NAME', 'PAIILS - Formation Anglais');
define('CONTACT_EMAIL', 'info@paiils.org');
define('ADMIN_EMAIL', 'admin@paiils.org');

// Paramètres de sécurité renforcée
session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'domain' => '',
    'secure' => true,      // HTTPS uniquement
    'httponly' => true,    // Pas d'accès JavaScript
    'samesite' => 'Strict' // Protection CSRF
]);

echo "<hr>";
echo "<h3>🚀 Configuration prête pour InfinityFree !</h3>";
echo "<p>Suivez maintenant les étapes d'inscription sur InfinityFree.</p>";
?>