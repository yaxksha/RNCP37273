<?php
session_start();

require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../config/connexionDB.php';

$request = $_SERVER['REQUEST_URI'];
$request = strtok($request, '?');

switch ($request) {
    case '/':
        require_once '../app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
        
    case '/cours':
        require_once '../app/controllers/CoursController.php';
        $controller = new CoursController();
        $controller->index();
        break;

    case '/cours/hiragana':
        require_once '../app/controllers/CoursController.php';
        $controller = new CoursController();
        $controller->hiragana($pdo);
        break;
    case '/cours/katakana':
        require_once '../app/controllers/CoursController.php';
        $controller = new CoursController();
        $controller->katakana($pdo);
        break;

    case '/cours/kanji':
        require_once '../app/controllers/CoursController.php';
        $controller = new CoursController();
        $controller->kanji($pdo);
        break;

    case '/cours/hiragana/quizz':
        require_once '../app/controllers/QuizzController.php';
        $controller = new QuizzController();
        $controller->index();
        break;

    case '/cours/hiragana/quizz/start':
        require_once '../app/controllers/QuizzController.php';
        $controller = new QuizzController();
        $controller->quizzStart($pdo);
        break;
    
    case '/cours/hiragana/quizz/resultat':
        require_once '../app/controllers/QuizzController.php';
        $controller = new QuizzController();
        $controller->quizzResultats($pdo);
        break;



    case '/cours/katakana/quizz':
    require_once '../app/controllers/QuizzController.php';
    $controller = new QuizzController();
    $controller->index();
    break;

    case '/cours/katakana/quizz/start':
    require_once '../app/controllers/QuizzController.php';
    $controller = new QuizzController();
    $controller->quizzStart($pdo);
    break;
    
    case '/cours/katakana/quizz/resultat':
    require_once '../app/controllers/QuizzController.php';
    $controller = new QuizzController();
    $controller->quizzResultats($pdo);
    break;

    case '/login':
    require_once '../app/controllers/LoginController.php';
    $controller = new LoginController();
    $controller->login($pdo);
    break;

    case '/signup':
    require_once '../app/controllers/LoginController.php';
    $controller = new LoginController();
    $controller->signup($pdo);
    break;

    case '/activation':
        require_once '../app/controllers/LoginController.php';
        $controller = new LoginController();
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
            $controller->sendActivationEmail($pdo);
        } else if (isset($_GET['token'])) {
     
            $controller->activateAccount($pdo);
        } else {
          
            $controller->activation();
        }
        break;
    
    case '/resetMotDePasse':
    require_once '../app/controllers/LoginController.php';
    $controller = new LoginController();
    $controller->resetMotDePasse($pdo);
    break;


    case '/deconnexion':
    require_once '../app/controllers/LoginController.php';
    $controller = new LoginController();
    $controller->deconnexion();
    break;
    
    case '/dashboard':
    require_once '../app/controllers/DashboardController.php';
    $controller = new DashboardController();
    $controller->index($pdo);
    break;

    case '/forum':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->index($pdo);
    break;

    case preg_match('#^/forum/([0-9]+)$#', $request, $matches):
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->forumCategorie($pdo, $matches[1]); // $matches[1] contient l'id
    break;

    case '/deleteMessage.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->deleteMessage($pdo);
    break;

    case '/deleteMessageAdmin.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->deleteMessageAdmin($pdo);
    break;

    case '/editMessage.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->editMessage($pdo);
    break;

    case '/signalMessage.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->signalerMessage($pdo);
    break;

    case '/lockThread.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->lockThread($pdo);
    break;

    case '/reOpenThread.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->reOpenThread($pdo);
    break;
    
    case '/pinThread.php':
    require_once '../app/controllers/ForumController.php';
    $controller = new ForumController();
    $controller->pinThread($pdo);
    break;

    case '/updateUserStatus.php':
    require_once '../app/controllers/DashboardController.php';
    $controller = new DashboardController();
    $controller->updateUserStatus($pdo);
    break;

    case '/updateUserRole.php':
    require_once '../app/controllers/DashboardController.php';
    $controller = new DashboardController();
    $controller->updateUserRole($pdo);
    break;

    case '/updateSignalementStatut.php':
    require_once '../app/controllers/DashboardController.php';
    $controller = new DashboardController();
    $controller->updateSignalementStatus($pdo);
    break;

    case '/deleteUser.php':
    require_once '../app/controllers/DashboardController.php';
    $controller = new DashboardController();
    $controller->deleteUser($pdo);
    break;
    default:
       $notFound = true;
        break;
    
}

if (!empty($notFound)) {

    if (preg_match('#^/forum/([0-9]+)$#', $request, $matches)) {
        $id = (int)$matches[1]; 

        if ($id > 3) {
            http_response_code(404);
            echo "Catégorie non trouvée";
            exit;
        }

        require_once '../app/controllers/ForumController.php';
        $controller = new ForumController();
        $controller->forumCategorie($pdo, $id);
    }

    elseif (preg_match('#^/forum/([0-9]+)/([0-9]+)$#', $request, $matches)) {
        $idCategorie = (int)$matches[1];
        $idThread = (int)$matches[2];

        require_once '../app/controllers/ForumController.php';
        $controller = new ForumController();
        $controller->forumThread($pdo, $idThread);
    }

    else {
        echo "Page non trouvée";
    }
}

?>