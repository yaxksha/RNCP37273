<?php
  
$email ="";
$username="";



?>
      
      <div class="container contenu-main my-3 bg-light p-4 rounded shadow-sm">
        <h1 class="mb-4">Inscription</h1>
        <div class="login">
          <?php if ($erreur): ?>
              <div class="alert alert-danger">
                <?php echo $erreur; 

                ?>
              </div>
              <?php elseif ($inscription): ?>
                <div class="alert alert-success">
                  Inscription réussie ! Vous pouvez maintenant vous <a href="/login">connecter</a>.
                </div>
              <?php endif; ?>
          <form action="signup" method="post">
            <div class="mb-3">
              <label for="username" class="form-label">
                Nom d'utilisateur 
              </label>
              <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                value="<?= htmlspecialchars($username) ?>"
                required
              />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">
                Adresse e-mail 
              </label>
              <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                required
              />
            </div>
          <div class="alert alert-secondary" role="alert">
            Le mot de passe doit contenir :
            <ul class="mb-0">
              <li>Au moins <strong>6 caractères</strong></li>
              <li>Au moins <strong>1 lettre majuscule</strong></li>
              <li>Au moins <strong>1 lettre minuscule</strong></li>
              <li>Au moins <strong>1 chiffre</strong></li>
              <li>Au moins <strong>1 caractère spécial</strong> (ex. ! @ # $ % ^ & *)</li>
            </ul>
          </div>
            <div class="mb-3">
              <label for="password" class="form-label">
                Mot de passe
              </label>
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
              <label for="confirmPassword" class="form-label">
                Confirmer le mot de passe
              </label>
              <input
                type="password"
                class="form-control"
                id="confirmPassword"
                name="confirmPassword"
                required
              />
            </div>
            <button type="submit" class="btn btn-danger">
              Créer un compte
            </button>
          </form>
          <p class="mt-3">
            Déjà inscrit ?
            <a href="/login" class="text-danger">Se connecter</a>
          </p>
        </div>
      </div>
