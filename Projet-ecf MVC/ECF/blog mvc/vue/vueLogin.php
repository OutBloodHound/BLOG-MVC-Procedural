<?php 
ob_start() 
?>
<div class="formBackground">
    <form method="post" action="index.php?action=login">
        <h1 class="fontTitle mb-5">Welcome back!</h1>
        <div class="form-group">
            <label for="email" class="mb-3">Email address</label>
            <input type="email" class="form-control bg-secondary mb-4 " id="email" aria-describedby="emailHelp" placeholder="Enter email" name="email">
        </div>
        <div class="form-group">
            <label for="password" class="mb-3">Password</label>
            <input type="password" class="form-control mb-4 bg-secondary" id="password" placeholder="Password" name="password">
        </div>
        <button type="submit" class="btn buttonbBGindex ">Sign in</button>
        <hr>
        <a href="register.php" class="btn buttonbBGindex">Don't have an account? Register now !</a>
    </form>
</div>
<?php $contenu = ob_get_clean(); ?>

<?php require 'gabarit.php'; ?>