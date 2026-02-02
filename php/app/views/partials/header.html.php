<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>WeebFR</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
      rel="stylesheet"
      crossorigin="anonymous"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
      rel="stylesheet"
    />
     <link rel="stylesheet" href="/assets/styles/style.css">
  </head>
  <body>
    <header class="p-3 text-bg-danger">
      <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navigation principale">
          <a href="/" class="navbar-brand d-flex align-items-center text-white text-decoration-none me-4" aria-label="Retour à l'accueil">
            <svg class="bi me-2" width="40" height="32" role="img" aria-label="Icône de Bootstrap">
              <use xlink:href="#bootstrap"></use>
            </svg>
          </a>
          <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Activer la navigation">
            <span class="navbar-toggler-icon custom-toggler-icon" aria-hidden="true"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a href="/" class="nav-link px-2 <?php echo isset($active) && $active == 'home' ? 'active' : ''; ?>" aria-label="Page d'accueil">Home</a>
              </li>
              <li class="nav-item">
                <a href="/cours" class="nav-link px-2 <?php echo isset($active) && $active == 'cours' ? 'active' : ''; ?>" aria-label="Page des cours">Cours</a>
              </li>
              <li class="nav-item">
                <a href="/forum" class="nav-link px-2 <?php echo isset($active) && $active == 'forum' ? 'active' : ''; ?>" aria-label="Page du forum">Forum</a>
              </li>
              <li class="nav-item">
                <a href="/contact" class="nav-link px-2 <?php echo isset($active) && $active == 'contact' ? 'active' : ''; ?>" aria-label="Formulaire de contact">Contact</a>
              </li>
            </ul>

            <div class="d-flex">
              <?php 
              if(isset($_SESSION['user'])){
                echo '<a href="/dashboard" class="btn btn-outline-light me-2" aria-label="Accéder au tableau de bord">'.$_SESSION['user']['username'].'</a>';
                echo '<a href="/deconnexion" class="btn btn-outline-light" aria-label="Déconnexion">Déconnexion</a>';
              } else {
                echo '<a href="/login" class="btn btn-outline-light me-2" aria-label="Se connecter">Login</a>';
                echo '<a href="/signup" class="btn btn-light text-danger" aria-label="S’inscrire">Sign-up</a>';
              }
              ?>
            </div>
          </div>
        </nav>
      </div>
    </header>

    <main>