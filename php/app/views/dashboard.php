<?php

if (!isset($_SESSION['user'])) {
    header('Location: /login');
    exit;
}

$username = $_SESSION['user']['username'];

?>

<div class="container my-4">
    <div class="row">
             <div class="col-md-4">
            <div class="bg-light p-4 rounded shadow-sm">
                <h4><?= $username ?></h4>
                <ul class="list-unstyled">
                    <li><a href="/dashboard?resultats" class="text-danger">Résultats Quizz</a></li>
                    <li><a href="/dashboard?forum" class="text-danger">Forum</a></li>
                    <li><a href="/dashboard?settings" class="text-danger">Paramètres du compte</a></li>
                </ul>

                <?php if($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['role'] === 'modo'): ?>
                    <span>Partie Admin</span>
                    <ul class="list-unstyled admin-panel">
                        <li><a href="/dashboard?gestionThreads" class="text-danger">Gestion threads</a></li>
                        <li><a href="/dashboard?gestionMessages" class="text-danger">Gestion messages forum</a></li>
                        <li><a href="/dashboard?gestionSignalements" class="text-danger">Gestion signalements</a></li>

                        <li><a href="/dashboard?gestionUsers" class="text-danger">Gestion utilisateurs</a></li>

                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-8">
                <div class="contenu-main bg-light p-4 rounded shadow-sm">
                            <?php   
                                   

                                    if(isset($_GET['settings'])){
                                       
                                        require_once('partials/dashboardParametresUser.html.php');
                                    }elseif(isset($_GET['resultats'])){
                                        require_once('partials/dashboardResultats.html.php');
                                    } elseif(isset($_GET['forum'])){
                                        require_once('partials/dashboardForum.html.php');
                                    }elseif(isset($_GET['gestionMessages'])){
                                        require_once('partials/dashboardForumMessagesAdmin.html.php');
                                    }elseif(isset($_GET['gestionThreads'])){
                                        require_once('partials/dashboardForumThreadsAdmin.html.php');
                                    }elseif(isset($_GET['gestionUsers'])){
                                        require_once('partials/dashboardUsersAdmin.html.php');
                                    }elseif(isset($_GET['gestionSignalements'])){
                                        require_once('partials/dashboardForumMessagesSignalesAdmin.html.php');
                                    }else{
                                        echo '<h1>Bienvenue ' . htmlspecialchars($username) . '</h1>';
                                         if(isset($_SESSION['user'] )&& $_SESSION['user']['status']=='banned') {
                                            echo "Vous êtes banni, vous ne pouvez plus participer à l'activité du Forum";
                                        }
                                    
                                    }
                                    
                            ?>
                </div>
        </div>

   

    </div>
</div>


