<?php
/**
 * CONTRÔLEUR D'AFFICHAGE D'ARTICLE
 * Ce fichier gère la logique pour afficher un article spécifique et ses commentaires.
 */

// Importation du modèle pour accéder aux fonctions de la base de données
require_once '../modele/modele.php';

// Récupération de l'ID de l'article passé dans l'URL (ex: article.php?id=12)
$id_article = $_GET['id'];

/**
 * LOGIQUE DE COMMENTAIRE (Actuellement commentée/désactivée)
 * Ce bloc permettrait de traiter l'envoi d'un nouveau commentaire via un formulaire POST.
 */
/*
if(isset($_POST) && !empty($_POST)){
    $contenu = htmlspecialchars($_POST['contenu']);
    $user_id = $_SESSION['user']['id'];
    addCommentaire($contenu, $user_id, $id_article);
    header("location: article.php?id=" . $id_article);
    exit;
}
*/

try {
    // Vérification de la présence et de la validité de l'identifiant de l'article
    if (isset($id_article) && !empty($id_article)) {
        
        // Appel au modèle pour récupérer les données de l'article correspondant à l'ID
        $article = getArticleById($id_article);
        
        // Appel au modèle pour récupérer tous les commentaires liés à cet article
        $commentaires = getCommentaireByArticle($id_article);
        
        // Appel de la vue pour générer l'affichage HTML avec les données récupérées
        require 'vueArticle.php';
    }
    else {
        // Si l'ID est absent ou vide, on génère une erreur
        throw new Exception("Aucun identifiant d'article", 1);
    }
} catch (\Throwable $th) {
    // En cas d'erreur (ID invalide, problème BDD, etc.), on affiche l'exception
    echo $th;
}

/**
 * NOTE : Les inclusions de header, footer et la mise en mémoire tampon (ob_start) 
 * sont ici commentées car elles sont probablement gérées par le gabarit (layout)
 * appelé à l'intérieur de 'vueArticle.php'.
 */