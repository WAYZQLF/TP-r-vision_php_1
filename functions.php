<?php
/**
 * Fichier contenant toutes les fonctions du projet
 */

// Fix timezone
date_default_timezone_set('Europe/Paris');

// PARTIE 2 : Fonctions de base

function calculer_age($annee_naissance) {
    $annee_actuelle = date('Y');
    $age = $annee_actuelle - $annee_naissance;
    return $age;
}

function determiner_categorie($age) {
    if ($age >= 18) {
        return "Senior";
    } elseif ($age >= 15) {
        return "Cadet";
    } elseif ($age >= 12) {
        return "Minime";
    } elseif ($age >= 9) {
        return "Benjamin";
    } elseif ($age >= 6) {
        return "Poussin";
    } else {
        return "Trop jeune";
    }
}

function generer_numero_licence() {
    return rand(100000, 999999);
}

// PARTIE 3 : Tableaux associatifs

function creer_licencie($nom, $prenom, $annee_naissance) {
    $age = calculer_age($annee_naissance);
    
    return [
        'numero_licence' => generer_numero_licence(),
        'nom' => strtoupper($nom),
        'prenom' => $prenom,
        'annee_naissance' => $annee_naissance,
        'age' => $age,
        'categorie' => determiner_categorie($age),
        'date_inscription' => date('d/m/Y')
    ];
}

// PARTIE 6 : Gestion des fichiers

function sauvegarder_licencie($licencie, $fichier) {
    // Créer le dossier data/ s'il n'existe pas
    $dossier = dirname($fichier);
    if (!is_dir($dossier)) {
        mkdir($dossier, 0755, true);
    }
    
    $data = serialize($licencie) . "\n";
    return file_put_contents($fichier, $data, FILE_APPEND) !== false;
}

function charger_licencies($fichier) {
    if (!file_exists($fichier)) {
        return [];
    }
    
    $lignes = file($fichier, FILE_IGNORE_NEW_LINES);
    $licencies = [];
    
    foreach ($lignes as $ligne) {
        if (!empty($ligne)) {
            $licencies[] = unserialize($ligne);
        }
    }
    
    return $licencies;
}

// PARTIE 7 : Base de données

function connecter_bdd() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }
    
    $conn->set_charset('utf8');
    return $conn;
}

function inserer_licencie_bdd($licencie) {
    $conn = connecter_bdd();
    
    $sql = "INSERT INTO licencies (numero_licence, nom, prenom, annee_naissance, age, categorie, date_inscription) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param('sssiiis', 
        $licencie['numero_licence'],
        $licencie['nom'],
        $licencie['prenom'],
        $licencie['annee_naissance'],
        $licencie['age'],
        $licencie['categorie'],
        $licencie['date_inscription']
    );
    
    $resultat = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $resultat;
}

function obtenir_tous_licencies() {
    $conn = connecter_bdd();
    
    $sql = "SELECT * FROM licencies ORDER BY nom";
    $result = $conn->query($sql);
    
    $licencies = [];
    
    while ($row = $result->fetch_assoc()) {
        $licencies[] = $row;
    }
    
    $conn->close();
    
    return $licencies;
}

// PARTIE 8 : Validation et sécurité

function valider_formulaire($nom, $prenom, $annee_naissance) {
    $erreurs = [];
    
    if (empty($nom)) {
        $erreurs[] = "Le nom est obligatoire";
    }
    
    if (empty($prenom)) {
        $erreurs[] = "Le prénom est obligatoire";
    }
    
    if ($annee_naissance < 1950 || $annee_naissance > 2020) {
        $erreurs[] = "L'année de naissance doit être entre 1950 et 2020";
    }
    
    return [
        'valide' => count($erreurs) === 0,
        'erreurs' => $erreurs
    ];
}

function nettoyer_donnee($donnee) {
    $donnee = trim($donnee);
    $donnee = strip_tags($donnee);
    $donnee = htmlspecialchars($donnee);
    return $donnee;
}

function obtenir_licencie_par_numero($numero_licence) {
    $conn = connecter_bdd();
    
    $sql = "SELECT * FROM licencies WHERE numero_licence = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $numero_licence);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $licencie = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $licencie;
}

?>