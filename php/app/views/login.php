<div class="container contenu-main my-3 bg-light p-4 rounded shadow-sm">
    <h1 class="mb-4">Connexion</h1>
    <div class="login">
        <?php if (isset($message)) : ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (!empty($erreur)) : ?>
            <div class="alert alert-danger"><?php echo $erreur; ?></div>
        <?php endif; ?>
        
        <?php if (isset($deconnexion)) : ?>
            <div class="alert alert-success"><?php echo $deconnexion; ?></div>
        <?php endif; 
        ?>
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']);?>
        <?php endif;
        ?> 
        <form method="POST" action="/login">
            <div class="mb-3">
                <label for="login" class="form-label">Adresse e-mail ou nom d'utilisateur</label>
                <input type="text" class="form-control" id="login" name="login" required placeholder="Entrez votre email ou nom d'utilisateur">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <a href="/resetMotDePasse" class="text-danger">Mot de passe oublié</a>
            </div>
            <button type="submit" class="btn btn-danger">Se connecter</button>
        </form>
        <p class="mt-3">
            <a href="/signup" class="text-danger">Créer un compte</a>
        </p>
    </div>
</div>
