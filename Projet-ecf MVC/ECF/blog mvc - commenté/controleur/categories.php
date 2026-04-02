<?php 
/**
 * CONTRÔLEUR DE CATÉGORIE
 * Ce fichier gère l'affichage des articles appartenant à une catégorie spécifique.
 */

// Importation du modèle pour accéder aux fonctions SQL (getCategoriesById, etc.)
require_once '../modele/modele.php';

// Récupération de l'identifiant de la catégorie via l'URL (ex: categories.php?id=3)
$id_categorie = $_GET['id'];

try {
    // Vérification de la présence et de la validité de l'ID de catégorie
    if (isset($id_categorie) && !empty($id_categorie)) {
        
        // 1. Récupération des informations de la catégorie elle-même (nom/label)
        $categorie = getCategoriesById($id_categorie);
        
        // 2. Récupération de la liste des articles liés à cette catégorie
        $articles = getArticleByCategorie($id_categorie);
        
        // 3. Appel de la vue pour afficher les résultats à l'utilisateur
        require 'vueCategorie.php';
    }
    else {
        // Si l'ID est manquant dans l'URL, on déclenche une erreur
        throw new Exception("Aucun identifiant de catégorie fourni", 1);
    }
} catch (\Throwable $th) {
    // Capture et affiche l'erreur (problème de base de données, ID inexistant, etc.)
    echo $th;
}