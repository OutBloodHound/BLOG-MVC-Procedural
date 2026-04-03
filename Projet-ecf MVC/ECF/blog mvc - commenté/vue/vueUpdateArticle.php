<?php 
ob_start() 
?>
<div class="formBackground">
    <form method="post" enctype="multipart/form-data" action="index.php?action=modifierArticle&id=<?= $id_article ?>">
        <h1 class="fontTitle mb-5">Modifiez votre article</h1>
        <div class="form-group">
            <input type="text" class="form-control bg-secondary mb-4 " id="titre" placeholder="Title" name="titre" value="<?php echo htmlspecialchars($article['titre']) ?>">
        </div>
        <div class="form-group">
            <input type="date" class="form-control bg-secondary mb-4 " id="date" name="date" value="<?php echo htmlspecialchars($article['date_sortie']) ?>">
        </div>
        <div class="form-group">
            <input type="file" class="form-control mb-4 bg-secondary" id="image" name="image" value="<?php echo htmlspecialchars($article['image']) ?>">
        </div>
        <div class="form-group">
            <textarea class="form-control bg-secondary mb-4" id="contenu" placeholder="Enter your content..." name="contenu" rows="5"><?php echo htmlspecialchars($article['contenu']) ?></textarea>
        </div>
        <p>Catégories :</p>
        <div class="d-flex flex-column justify-content-center">
            <?php foreach ($categories as $categorie) { ?>
                <div>
                    <input class="form-check-input mb-3" type="checkbox" name="categories[]" value="<?php echo $categorie['id_categorie'] ?>"
                    <?php if(in_array($categorie['id_categorie'], $id_categorie_article)) echo 'checked'?>>
                    <?php echo $categorie['label'] ?>
                </div>
            <?php } ?>
        </div>
        <div class="d-flex justify-content-evenly">
            <button type="submit" class="btn buttonbBGindex mt-5">Modifier</button>
            <a href="index.php?action=supprArticle&id=<?= $id_article ?>" class="btn buttonbBGindex mt-5">Supprimer l'article</a>
        </div>
    </form>
</div>
<?php $contenu = ob_get_clean(); ?>

<?php require 'gabarit.php'; ?>