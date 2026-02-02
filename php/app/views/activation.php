<div class="container contenu-main my-3 bg-light p-4 rounded shadow-sm">
    <h1 class="mb-4">Activation</h1>
    <div class="login">
        <?php
            if (isset($_SESSION['inscription'])) {
                echo '<div class="alert alert-success">' . $_SESSION['inscription'] . '</div>';
                unset($_SESSION['inscription']);
            }
            if (isset($_SESSION['erreur'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['erreur'] . '</div>';
                unset($_SESSION['erreur']);
            }
        ?>
        <form action="/activation" method="POST">
            <label for="email">Renseignez votre email pour recevoir à nouveau le lien d’activation :</label>
            <input type="email" placeholder="Email" required name="email" id="email" class="form-control my-2">
            <button type="submit" class="btn btn-primary">Renvoyer le mail d'activation</button>
        </form>
    </div>
</div>
