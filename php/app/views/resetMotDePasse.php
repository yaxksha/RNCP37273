

    <div class="container contenu-main my-3 bg-light p-4 rounded shadow-sm">
        <?php if (!$token): ?>
            <h1 class="mb-4">Mot de passe oublié</h1>
        <?php else: ?>
            <h1 class="mb-4">Réinitialisation du mot de passe</h1>
        <?php endif; ?>

        <div class="login">
            <?php if ($erreur): ?>
                <div class="alert alert-danger"><?= $erreur ?></div>
            <?php elseif ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
                <?php if ($token && !$erreur): ?>
                    <p><a href="/login" class="btn btn-danger">Se connecter</a></p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (!$success): ?>
                <?php if (!$token): ?>
                    <form action="/resetMotDePasse" method="post">
                        <label for="email">Entrez votre adresse email :</label>
                        <input type="email" id="email" name="email" class="form-control my-2" placeholder="Votre email" required>
                        <button type="submit" class="btn btn-danger">Envoyer le lien de réinitialisation</button>
                    </form>
                    <p class="mt-3">
                        Retour à la <a href="/login" class="text-danger">connexion</a>.
                    </p>
                <?php else: ?>
                    <form action="/resetMotDePasse?token=<?= htmlspecialchars($token) ?>" method="post">
                        <div class="mb-3">
                            <label for="password">Nouveau mot de passe</label>
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                required
                                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}"
                                title="6 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial"
                            />
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword">Confirmer le mot de passe</label>
                            <input
                                type="password"
                                class="form-control"
                                id="confirmPassword"
                                name="confirmPassword"
                                required
                            />
                        </div>
                        <button type="submit" class="btn btn-danger">Modifier mon mot de passe</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
