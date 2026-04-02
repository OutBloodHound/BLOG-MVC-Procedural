<?php 
ob_start() 
?>
<div class="formBackground">
    <form method="post" enctype="multipart/form-data" action="index.php?action=addArticle">
        <h1 class="fontTitle mb-5">Welcome!</h1>
        <div class="form-group">
            <input type="text" class="form-control bg-secondary mb-4 " id="titre" placeholder="Title" name="titre">
        </div>
        <div class="form-group">
            <input type="date" class="form-control bg-secondary mb-4 " id="date" name="date">
        </div>
        <div class="form-group">
            <input type="file" class="form-control mb-4 bg-secondary" id="image" name="image">
        </div>
        <div class="form-group">
            <textarea class="form-control bg-secondary mb-4" id="contenu" placeholder="Enter your content..." name="contenu" rows="5"></textarea>
        </div>
        <p>Catégories :</p>
        <div class="d-flex flex-column justify-content-center"> 
            <?php foreach ($categories as $categorie) { ?>
                <div>                      
                    <input class="form-check-input mb-3" type="checkbox" name="categories[]" value="<?php echo $categorie['id_categorie'] ?>">
                    <?php echo $categorie['label'] ?>
                </div>
            <?php } ?>
        </div>
        <button type="submit" class="btn buttonbBGindex mt-5">Publish</button>
    </form>
</div>
<?php $contenu = ob_get_clean(); ?>

<?php require 'gabarit.php'; ?>