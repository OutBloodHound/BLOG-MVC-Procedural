<?php
// ob_start();
// require_once 'function.php';
// require_once 'partials/header.php';

require_once '../modele/modele.php';

$id_article = $_GET['id'];


// if(isset($_POST) && !empty($_POST)){
//     $contenu = htmlspecialchars($_POST['contenu']);
//     $user_id = $_SESSION['user']['id'];
//     addCommentaire($contenu, $user_id, $id_article);
//     header("location: article.php?id=" . $id_article);
//     exit;
// }
try {
    if (isset($id_article) && !empty($id_article)) {
        $article = getArticleById($id_article);
        $commentaires = getCommentaireByArticle($id_article);
        require 'vueArticle.php';
    }
    else{
        throw new Exception("Aucun identifiant d'article", 1);
        
    }
} catch (\Throwable $th) {
    echo $th;
}






// require_once 'partials/footer.php';
// ob_end_flush();
