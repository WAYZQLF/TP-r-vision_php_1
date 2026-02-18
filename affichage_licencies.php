<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des licenciés</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th {
            background: #3498db;
            color: white;
            padding: 15px;
            text-align: left;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .total {
            background: white;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            color: #2c3e50;
        }
        .retour {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }
        .vide {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 8px;
            color: #7f8c8d;
        }
        .numero-ligne {
            color: #7f8c8d;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>📋 Liste des licenciés du club</h1>

<?php
// Un seul require suffit
require 'functions.php';
require 'config.php';

// Charger les licenciés depuis le fichier
$licencies_fichier = charger_licencies(FICHIER_LICENCIES);

// Licenciés statiques (pour la démo)
$licencies_statiques = [
    creer_licencie("Dupont", "Jean", 2010),
    creer_licencie("Martin", "Sophie", 2008),
    creer_licencie("Bernard", "Luc", 1995),
    creer_licencie("Petit", "Marie", 2012),
    creer_licencie("Durand", "Thomas", 2005)
];

// Fusionner les deux listes
$licencies = array_merge($licencies_statiques, $licencies_fichier);

// Vérifier si le tableau est vide
if (empty($licencies)) {
    echo "<div class='vide'>Aucun licencié inscrit pour le moment.</div>";
} else {
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>#</th>";
    echo "<th>Numéro de licence</th>";
    echo "<th>Nom</th>";
    echo "<th>Prénom</th>";
    echo "<th>Âge</th>";
    echo "<th>Catégorie</th>";
    echo "<th>Date d'inscription</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    
    $numeroLigne = 1;
    
    foreach ($licencies as $licencie) {
        echo "<tr>";
        echo "<td class='numero-ligne'>" . $numeroLigne . "</td>";
        echo "<td>" . htmlspecialchars($licencie['numero_licence']) . "</td>";
        echo "<td>" . htmlspecialchars($licencie['nom']) . "</td>";
        echo "<td>" . htmlspecialchars($licencie['prenom']) . "</td>";
        echo "<td>" . $licencie['age'] . " ans</td>";
        echo "<td>" . htmlspecialchars($licencie['categorie']) . "</td>";
        echo "<td>" . htmlspecialchars($licencie['date_inscription']) . "</td>";
        echo "</tr>";
        
        $numeroLigne++;
    }
    
    echo "</tbody>";
    echo "</table>";
    
    echo "<div class='total'>Total : " . count($licencies) . " licencié(s)</div>";
}
?>

    <a href="index.php" class="retour">← Retour à l'accueil</a>

</body>
</html>