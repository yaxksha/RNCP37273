<?php

    unset($_SESSION['user']);
    $_SESSION['deconnexion'] = "Vous avez été déconnecté.";
    header('Location: /login');
    exit;
?>