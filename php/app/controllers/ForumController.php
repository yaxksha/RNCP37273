<?php
 
    require_once(__DIR__ . "/../../core/AbstractController.php");
    require_once(__DIR__ . '/../models/ForumCategorie.php');
    require_once(__DIR__ . '/../models/ForumThread.php');
    require_once(__DIR__ . '/../models/ForumMessage.php');
    class ForumController extends AbstractController {
    private $forumCategorieModel;
    private $forumThreadModel;
    private $forumMessageModel;
    

    public function __construct(){
        $this->forumCategorieModel = new ForumCategorie();
        $this->forumThreadModel = new ForumThread();
        $this->forumMessageModel = new ForumMessage();
    }
    public function index($pdo) {
        $listeCategories = $this->forumCategorieModel->findAll($pdo); // récupération des catégories dans la bdd (id + nom de la categorie)
       $dataForum= [];
      
       // on va récupérer les 3 derniers threads par categorie et les derniers messages de chaque thread
        foreach ($listeCategories as $categorie){
      
             $nomCategorie = $categorie['categorie'];
   
             $listeDerniersThread = $this->forumThreadModel->derniersThreadsDeLaCategorie($pdo, $categorie['id']); 
            $dataForum[$nomCategorie] = [];
                    
             foreach($listeDerniersThread as $thread){
               
                $idThread = $thread['id'];

                $dernierMessage = $this->forumMessageModel->dernierMessageDuThread($pdo, $idThread);
              
                $dataForum[$nomCategorie][] = [
                'thread' => $thread,
                'dernier_message' => $dernierMessage
            ];  

             }
        }
        //  var_dump($dataAccueilForum);

            
           $this->render('forum', [
            'dataForum' => $dataForum,
          
        ]);
    }

    public function forumCategorie($pdo, $id) {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $token = $_POST['form_token'] ?? null;

     if (!$token || !isset($_SESSION['form_token']) || $token !== $_SESSION['form_token']) {
         die("Requête invalide ou déjà soumise.");
     }
    
    
            unset($_SESSION['form_token']);
             $contenu = trim($_POST['contenu']);
             $titre = trim($_POST['titre']);
             $id_user = $_SESSION['user']['id'];            
             
             $id_thread = $this->forumThreadModel->addNouveauThread($pdo, $titre,$id_user, $id, $contenu);

            if ($id_thread) {
                header("Location: /forum/$id/$id_thread");
                exit;        
            }
        }
            $dataForum= [];
            $nomCategorie =$this->forumCategorieModel->getCategory($pdo, $id);
            $nomCategorie = $nomCategorie["categorie"];
            $listeThread = $this->forumThreadModel->findAllForThisCategory($pdo, $id);
                foreach($listeThread as $thread){
                
                    $idThread = $thread['id'];

                    $dernierMessage = $this->forumMessageModel->dernierMessageDuThread($pdo, $idThread);
                
                    $dataForum[] = [
                    'thread' => $thread,
                    'dernier_message' => $dernierMessage
                    ];  
                }
            if (!isset($_SESSION['form_token'])) {
                $_SESSION['form_token'] = bin2hex(random_bytes(32));
            }
            $this->render('forumCategorie', [
                'dataForum' => $dataForum,
                'nomCategorie' => $nomCategorie,
                'form_token' => $_SESSION['form_token']

            ]);
    }
    
    public function forumThread($pdo, $id) {
        $thread =$this->forumThreadModel->getThread($pdo, $id);
        $categorie =$this->forumCategorieModel->getCategory($pdo,$thread['id_categorie']);
        $uri = $_SERVER['REQUEST_URI'];
        $segments = explode('/', trim($uri, '/'));
        $id_category = $segments[1]; 
        if($id_category != $thread['id_categorie']){
            header('Location: /forum/'.$thread['id_categorie']."/".$thread['id']);
            exit;
        }
        
        
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $message = trim($_POST['contenu']);
            $id_user = $_SESSION['user']['id'];
            $this->forumMessageModel->sendMessageForum($pdo, $message, $id_user, $id);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        $listeMessages = $this->forumMessageModel->findAllForThisThread($pdo, $id);
 
        
      
   
        $this->render('forumThread', [
            'listeMessages' => $listeMessages,
            'categorie' => $categorie,
            'thread' => $thread

        ]);
    }
    public function deleteMessage($pdo) {
        if (!isset($_SESSION['user'])) {
            header('Location: /login.php');
            exit;
        }
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_message'])) {
                $id_message = (int)$_POST['id_message'];

                $forumMessageModel = new ForumMessage();
                $forumMessageModel->deleteMessageForum(
                    $pdo,
                    $id_message,
                    $_SESSION['user']['id'],
                    $_SESSION['user']['role']
                );            }
        
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
     
    }
    public function deleteMessageAdmin($pdo) {
        if (!isset($_SESSION['user'])) {
            header('Location: /login.php');
            exit;
        }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_message'])) {
        $id_message = (int)$_POST['id_message'];

        $forumMessageModel = new ForumMessage();
        $forumMessageModel->deleteMessageForumAdmin($pdo, $id_message);
    }

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
      
    }

    public function editMessage($pdo){
        if (!isset($_SESSION['user'])) {
            header('Location: /login.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_message = $_POST['id_message'];
            $contenu = trim($_POST['contenu']);
            $id_user = $_SESSION['user']['id'];
            $this->forumMessageModel->updateMessage($pdo,$id_message,$id_user,$contenu);

        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    public function signalerMessage($pdo){
        if (!isset($_SESSION['user'])) {
             header('Location: /login.php');
             exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_message = $_POST['id_message'];
            $raison = $_POST['raison'];
            $id_user = $_SESSION['user']['id'];
        
            
            $success = $this->forumMessageModel->signalerMessage($pdo, $id_message, $id_user, $raison);
        
                if ($success) {
                    $_SESSION['flash_success'] = "Le message a été signalé avec succès.";
                } else {
                    $_SESSION['flash_error'] = "Impossible de signaler le message.";
                }
            }   

            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
            }
        
            public function lockThread($pdo){
                if (!isset($_SESSION['user'])) {
                    header('Location: /login.php');
                    exit;
                }

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $id_thread = $_POST['id_thread'];
                
                  
                    $this->forumThreadModel->verouillerThread($pdo, $id_thread);
                
        
                }

                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            }
            public function reOpenThread($pdo){
                if (!isset($_SESSION['user'])) {
                    header('Location: /login.php');
                    exit;
                }

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $id_thread = $_POST['id_thread'];
                
                  
                    $this->forumThreadModel->rouvrirThread($pdo, $id_thread);
                
        
                }

                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            }
            public function pinThread($pdo){
                if (!isset($_SESSION['user'])) {
                    header('Location: /login.php');
                    exit;
                }

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $id_thread = $_POST['id_thread'];
                
                  
                    $this->forumThreadModel->pinThread($pdo, $id_thread);
                
        
                }

                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            }
            public function unpinThread($pdo){
                if (!isset($_SESSION['user'])) {
                    header('Location: /login.php');
                    exit;
                }

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $id_thread = $_POST['id_thread'];
                
                  
                    $this->forumThreadModel->unpinThread($pdo, $id_thread);
                
        
                }

                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            }
}