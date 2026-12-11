<?php
// Cette balise marque le début du code PHP exécuté par le serveur.
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

// On extrait le chemin demandé par le navigateur. Par exemple, /capteurs/1 devient capteurs/1.
$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
// On vérifie si le navigateur demande la page d’accueil ou un fichier qui existe.
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    // On laisse le serveur PHP servir le fichier demandé.
    return false;
// Fin du traitement des demandes de fichiers.
}

// Chaque entrée décrit un capteur. Son identifiant permet de retrouver son détail.
$capteurs = [
    // Le capteur 1 mesure la température en degrés Celsius. Il est actif.
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    // Le capteur 2 mesure l’humidité en pourcentage. Il est actif.
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    // Le capteur 3 mesure le CO2 en ppm. Il est inactif.
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    // Le capteur 4 mesure la luminosité en lux. Il est actif.
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
// Fin du tableau des capteurs.
];

// Cet en-tête indique au navigateur que la réponse contient du JSON en UTF-8.
header('Content-Type: application/json; charset=utf-8');

// GET /capteurs renvoie tous les capteurs. echo écrit le JSON dans la réponse HTTP.
if ($chemin === 'capteurs') {
    // On convertit le tableau complet en JSON et on l’envoie en gardant les accents lisibles.
    echo json_encode($capteurs, JSON_UNESCAPED_UNICODE);
    // On arrête le script après avoir envoyé la liste.
    return;
// Fin du bloc qui renvoie la liste.
}

// GET /capteurs/1 cherche le capteur dont l’identifiant figure dans le chemin.
foreach ($capteurs as $capteur) {
    // On compare le chemin demandé avec celui du capteur courant.
    if ($chemin === 'capteurs/' . $capteur['id']) {
        // On convertit le capteur trouvé en JSON et on l’envoie au navigateur.
        echo json_encode($capteur, JSON_UNESCAPED_UNICODE);
        // On arrête la recherche et le script après avoir envoyé la réponse.
        return;
    // Fin du bloc exécuté quand l’identifiant correspond.
    }
// Fin de la boucle qui parcourt les capteurs.
}

// Si aucune route ne correspond, on renvoie le statut HTTP 404 et un message JSON.
http_response_code(404);
// On envoie un objet JSON avec une propriété erreur.
echo json_encode(['erreur' => 'Capteur ou route introuvable']);
