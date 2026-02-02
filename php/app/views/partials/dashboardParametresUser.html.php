<?php
  
?>

      <h4 class="mt-4 mb-3">Modifier le mot de passe</h4>
          <?php if (isset($_SESSION['erreur'])) : ?>
              <div class="alert alert-danger"><?php echo $_SESSION['erreur']; ?></div>
          <?php 
            unset($_SESSION['erreur']);
            endif; ?>
          <form action="/dashboard" method="post" class="mb-5">
            <div class="mb-3">
              <label for="currentPassword" class="form-label">Mot de passe actuel</label>
              <input
                type="password"
                class="form-control"
                id="currentPassword"
                name="currentPassword"
                required
                
              />
            </div>

            <div class="alert alert-secondary" role="alert">
              Le nouveau mot de passe doit contenir :
              <ul class="mb-0">
                <li>Au moins <strong>6 caractères</strong></li>
                <li>Au moins <strong>1 lettre majuscule</strong></li>
                <li>Au moins <strong>1 lettre minuscule</strong></li>
                <li>Au moins <strong>1 chiffre</strong></li>
                <li>Au moins <strong>1 caractère spécial</strong> (ex. ! @ # $ % ^ & *)</li>
              </ul>
            </div>

            <div class="mb-3">
              <label for="newPassword" class="form-label">Nouveau mot de passe</label>
              <input
                type="password"
                class="form-control"
                id="newPassword"
                name="newPassword"
                required
                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}"
                title="6 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial"
              />
            </div>

            <div class="mb-3">
              <label for="confirmNewPassword" class="form-label">Confirmer le nouveau mot de passe</label>
              <input
                type="password"
                class="form-control"
                id="confirmNewPassword"
                name="confirmNewPassword"
                required
              />
            </div>

            <button type="submit" class="btn btn-danger">Modifier le mot de passe</button>
          </form>





        