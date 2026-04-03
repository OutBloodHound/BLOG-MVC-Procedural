<?php 
ob_start() 
?>
<div class="formBackground">
    <form method="post" action="index.php?action=modifyProfile&id=<?= $id_user?>">
        <h1 class="fontTitle mb-5">Hello <?= $user['pseudo']?></h1>
        <div class="form-group">
            <input type="text" class="form-control bg-secondary mb-4 " id="pseudo" placeholder="Enter Username" name="pseudo" value="<?= $user['pseudo'] ?>">
        </div>
        <div class="form-group">
            <input type="email" class="form-control bg-secondary mb-4 " id="email" aria-describedby="emailHelp" placeholder="Enter mail" name="email" value="<?= $user['email'] ?>">
        </div>
        
        <div class="form-group">
            <input type="password" class="form-control mb-4 bg-secondary" id="password" placeholder="Change password" name="password">
        </div>
        <button type="submit" class="btn buttonbBGindex">Confirm</button>
    </form>
</div>
<?php $contenu = ob_get_clean(); ?>

<?php require 'gabarit.php'; ?>