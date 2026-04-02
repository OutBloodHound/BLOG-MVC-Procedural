<?php 
require_once '../modele/modele.php';


    $id_categorie= $_GET['id'];

    try {
        if (isset($id_categorie) && !empty($id_categorie)) {
            
            $categorie = getCategoriesById($id_categorie);
            $articles = getArticleByCategorie($id_categorie);
            require 'vueCategorie.php';
        }
        else{
            throw new Exception("Aucun identifiant d'categorie", 1);
            
        }
    } catch (\Throwable $th) {
        echo $th;
    }