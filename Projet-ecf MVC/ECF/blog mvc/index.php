<?php
// require_once 'modele/modele.php';
// require_once 'vue/partials/header.php';

// $articles = getAllArticles();

// require_once 'vue/vueIndex.php';

// require_once 'partials/footer.php';
session_start();

require_once 'controleur/controleur.php';


try {
    if (isset($_GET['action'])) {

        if ($_GET['action'] == 'article') {
            if (isset($_GET['id'])) {
                $idArticle = intval($_GET['id']);
                if ($idArticle != 0) {
                    article($idArticle);
                } else {
                    throw new Exception("Id non valide");
                }
            } else {
                throw new Exception("Id non defini");
            }
        } elseif ($_GET['action'] == 'categorie') {
            $idCategorie = intval($_GET['id']);
            if ($idCategorie != 0) {
                categorie($idCategorie);
            } else {
                throw new Exception("Id non valide");
            }
        } elseif ($_GET['action'] == 'login') {
            login();
        } elseif ($_GET['action'] == 'connexion') {
            connexion();
        } elseif ($_GET['action'] == 'inscription') {
            inscription();
        } elseif ($_GET['action'] == 'register') {
            register();
        } elseif ($_GET['action'] == 'addArticle') {
            ajoutArticle();
        } elseif ($_GET['action'] == 'goToAddArticle') {
            goToAddArticle($_GET['id']);
        } elseif ($_GET['action'] == 'modifierArticle') {
            if (isset($_GET['id'])) {
                $idArticle = intval($_GET['id']);
                if ($idArticle != 0) {
                    modifierArticle($id_article);
                }
            }
        } elseif ($_GET['action'] == 'goToUpdateArticle') {
            goToUpdateArticle($_GET['id']);
        } else {
            throw new Exception("Action non valide");
        }
    } else {
        accueil();
    }
} catch (Exception $e) {
    echo "exception " . $e;
}
