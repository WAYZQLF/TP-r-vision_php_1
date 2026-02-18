<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traitement de l'inscription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .message {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .succes {
            color: #27ae60;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .erreur {
            color: #e74c3c;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .info {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
        }
        .info p {
            margin: 8px 0;
            color: #2c3e50;
        }
        .info strong {
            color: #34495e;
        }
        a {
            display: inline-block;
            margin: 10px 5px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover {
            background: #2980b9;
        }
        .boutons {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<?php
// PARTIE 6 : Inclure les fichiers nécessaires
require 'functions.php';
require 'config.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupérer les données du formulaire avec $_POST
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $annee_naissance = $_POST['annee_naissance'];
    
    // Vérifier que les champs ne sont pas vides
    if (!empty($nom) && !empty($prenom) && !empty($annee_naissance)) {
        
        // Créer le licencié avec creer_licencie()
        $licencie = creer_licencie($nom, $prenom, $annee_naissance);
        
        // PARTIE 6 : Sauvegarder dans le fichier
        $sauvegarde_reussie = sauvegarder_licencie($licencie, FICHIER_LICENCIES);
        
        if ($sauvegarde_reussie) {
            // Afficher un message de confirmation
            echo "<div class='message'>";
            echo "<div class='succes'>✅ Licencié inscrit avec succès !</div>";
            
            echo "<div class='info'>";
            echo "<h3>📋 Informations enregistrées :</h3>";
            echo "<p><strong>Nom :</strong> " . htmlspecialchars($licencie['nom']) . "</p>";
            echo "<p><strong>Prénom :</strong> " . htmlspecialchars($licencie['prenom']) . "</p>";
            echo "<p><strong>Numéro de licence :</strong> " . htmlspecialchars($licencie['numero_licence']) . "</p>";
            echo "<p><strong>Âge :</strong> " . $licencie['age'] . " ans</p>";
            echo "<p><strong>Catégorie :</strong> " . htmlspecialchars($licencie['categorie']) . "</p>";
            echo "<p><strong>Date d'inscription :</strong> " . htmlspecialchars($licencie['date_inscription']) . "</p>";
            echo "</div>";
            
            echo "<div class='boutons'>";
            echo "<a href='formulaire_licencie.php'>← Nouveau licencié</a>";
            echo "<a href='affichage_licencies.php'>📋 Voir tous les licenciés</a>";
            echo "<a href='index.php'>🏠 Accueil</a>";
            echo "</div>";
            
            echo "</div>";
        } else {
            // Erreur lors de la sauvegarde
            echo "<div class='message'>";
            echo "<div class='erreur'>❌ Erreur lors de la sauvegarde</div>";
            echo "<p>Le licencié a été créé mais n'a pas pu être enregistré dans le fichier.</p>";
            echo "<a href='formulaire_licencie.php'>← Retour au formulaire</a>";
            echo "</div>";
        }
        
    } else {
        // Champs vides
        echo "<div class='message'>";
        echo "<div class='erreur'>❌ Erreur : Tous les champs sont obligatoires</div>";
        echo "<a href='formulaire_licencie.php'>← Retour au formulaire</a>";
        echo "</div>";
    }
    
} else {
    // Si le formulaire n'a pas été soumis, rediriger
    header('Location: formulaire_licencie.php');
    exit;
}
?>

</body>
</html>