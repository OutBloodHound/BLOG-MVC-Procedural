<?php

/**
 * ROUTEUR PRINCIPAL
 * Ce fichier est le point d'entrée unique de l'application (Architecture MVC).
 * Il analyse l'URL pour déterminer quelle action l'utilisateur souhaite effectuer.
 */

// Initialisation de la session pour stocker les informations de l'utilisateur connecté
session_start();

// Importation du contrôleur qui contient la logique métier pour chaque action
require_once 'controleur/controleur.php';

try {
    // On vérifie si une action est demandée dans l'URL (ex: index.php?action=article)
    if (isset($_GET['action'])) {

        // --- CAS : AFFICHAGE D'UN ARTICLE PRÉCIS ---
        if ($_GET['action'] == 'article') {
            if (isset($_GET['id'])) {
                // Conversion de l'ID en entier pour sécuriser la donnée
                $idArticle = intval($_GET['id']);
                if ($idArticle != 0) {
                    // Appelle la fonction article() du contrôleur
                    article($idArticle);
                } else {
                    throw new Exception("Id non valide");
                }
            } else {
                throw new Exception("Id non defini");
            }

            // --- CAS : FILTRAGE PAR CATÉGORIE ---
        } elseif ($_GET['action'] == 'categorie') {
            $idCategorie = intval($_GET['id']);
            if ($idCategorie != 0) {
                // Appelle la fonction categorie() du contrôleur
                categorie($idCategorie);
            } else {
                throw new Exception("Id non valide");
            }

            // --- CAS : GESTION DES UTILISATEURS (CONNEXION / INSCRIPTION) ---
        } elseif ($_GET['action'] == 'login') {
            // Traitement du formulaire de connexion
            login();
        } elseif ($_GET['action'] == 'connexion') {
            // Affichage de la vue de connexion
            connexion();
        } elseif ($_GET['action'] == 'inscription') {
            // Affichage de la vue d'inscription
            inscription();
        } elseif ($_GET['action'] == 'register') {
            // Traitement du formulaire d'inscription
            register();

            // --- CAS : CRÉATION D'ARTICLE ---
        } elseif ($_GET['action'] == 'addArticle') {
            // Traitement de l'insertion en base de données
            ajoutArticle();
        } elseif ($_GET['action'] == 'goToAddArticle') {
            // Affichage du formulaire de création d'article
            goToAddArticle();

            // --- CAS : MODIFICATION D'ARTICLE ---
        } elseif ($_GET['action'] == 'modifierArticle') {
            if (isset($_GET['id'])) {
                $idArticle = intval($_GET['id']);
                if ($idArticle != 0) {
                    // Traitement de la mise à jour (Note: attention à la variable $id_article ici)
                    modifierArticle($idArticle);
                }
            }
        } elseif ($_GET['action'] == 'goToUpdateArticle') {
            // Affichage du formulaire de modification pré-rempli
            goToUpdateArticle($_GET['id']);
        } elseif ($_GET['action'] == 'supprArticle') {
            if (isset($_GET['id'])) {
                $idArticle = intval($_GET['id']);
                if ($idArticle != 0) {
                    supprArticle($_GET['id']);
                }
            }
            // --- CAS PAR DÉFAUT SI L'ACTION N'EXISTE PAS ---
        } elseif ($_GET['action'] == 'modifyProfile') {
            if (isset($_GET['id'])) {
                $idUser = intval($_GET['id']);
                if ($idUser != 0) {
                    modifyProfile($idUser);
                }
            }
        } elseif ($_GET['action'] == 'goToUserProfile') {
            goToProfile();
        } elseif ($_GET['action'] == 'ajoutCommentaire') {
            ajoutCommentaire();
        }
        else {
            throw new Exception("Action non valide");
        }
    } else {
        // --- CAS PAR DÉFAUT : PAGE D'ACCUEIL ---
        // Si aucune action n'est précisée dans l'URL, on affiche la liste des articles
        accueil();
    }
} catch (Exception $e) {
    // Gestion des erreurs : affiche le message d'exception si un problème survient
    echo "exception " . $e;
}
