<?php
 
    require_once(__DIR__ . "/../../core/AbstractController.php");
     require_once '../app/models/User.php';
    class DashboardController extends AbstractController {

    public function index($pdo) {
        $message = "";
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $currentMDP = $_POST['currentPassword'];
            $username = $_SESSION['user']['username'];
            $newMDP = $_POST['newPassword'];
            $confirmNewMDP = $_POST['confirmNewPassword'];
            $user = new User();
            $message = $user->changePassword($pdo, $username, $currentMDP, $newMDP, $confirmNewMDP);
                if ($message === "Mot de passe modifié avec succès.") {
                        unset($_SESSION['user']); 
                        $_SESSION['success'] = $message;
                } else {
                    $_SESSION['erreur'] = $message;
                }  
            header('Location: /login');
            exit;
            
       }

        $user_id = $_SESSION['user']['id'];
        $user = new User();
        $resultats = $user->loadResultatsQuizz($pdo ,$user_id);
        $messages = $user->loadMessages($pdo, $user_id);
        if (isset($_SESSION['user']) && ($_SESSION['user']['role'] == 'admin' || $_SESSION['user']['role'] == 'modo')) {
           $filters = [
                'thread' => $_GET['thread'] ?? '',
                'user' => $_GET['user'] ?? '',
                'date' => $_GET['date'] ?? ''
            ];
           
           
            $allMessages = $user->loadMessagesAdmin($pdo, $filters);
            $allMessagesSignales = $user->loadMessagesSignalesAdmin($pdo);
            $allThreads = $user->loadThreadsAdmin($pdo);
            $allUsers = $user->loadUsersAdmin($pdo);

        $this->render('dashboard',  
        ['resultats' => $resultats,
        'messages' => $messages,
        'allMessages' => $allMessages,
        'allThreads' => $allThreads,
        'allUsers' => $allUsers,
        'allMessagesSignales' => $allMessagesSignales
    ]);
        }else{
            $this->render('dashboard',  
                ['resultats' => $resultats,
                'messages' => $messages
            ]);
        }
    
        }
    public function updateUserStatus($pdo){
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'modo'])) {
         header('Location: /');
         exit;
        }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_user'], $_POST['status'])) {
        $id_user = (int)$_POST['id_user'];
        $new_status = $_POST['status'];


        $userModel = new User();
        $userModel->updateUserStatus($pdo, $id_user, $new_status);
    }   

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    public function updateUserRole($pdo){
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /');
            exit;
        }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_user'], $_POST['role'])) {
            $id_user = (int)$_POST['id_user'];
            $new_role = $_POST['role'];
        
     

        $userModel = new User();
        $userModel->updateUserRole($pdo, $id_user, $new_role);
    }

            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
    }

    public function deleteUser($pdo){
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
         header('Location: /');
        exit;
    }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_user'])) {
            $id_user = (int)$_POST['id_user'];

            if ($id_user === (int)$_SESSION['user']['id']) {
                die("Vous ne pouvez pas supprimer votre propre compte administrateur !");
            }

            $userModel = new User();
            $userModel->deleteUser($pdo, $id_user);
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    public function updateSignalementStatus($pdo){
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'modo'])) {
         header('Location: /');
         exit;
        }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_signalement'], $_POST['statut'])) {
        $id_signalement = (int)$_POST['id_signalement'];
        $new_status = $_POST['statut'];


        var_dump($_POST);
        $userModel = new User();
        $userModel->updateSignalementStatus($pdo, $id_signalement, $new_status);
    }   

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}