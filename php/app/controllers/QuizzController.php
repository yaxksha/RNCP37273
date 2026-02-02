<?php

require_once(__DIR__ . "/../../core/AbstractController.php");
require_once(__DIR__ . "/../models/Kana.php");

class QuizzController extends AbstractController {
      private $kanaModel;

      public function __construct()
      {
          $this->kanaModel = new Kana();
      }

    public function index() {
       
      $uri = $_SERVER['REQUEST_URI'];

     
      $segments = explode('/', trim($uri, '/'));

      
      $typeKana = $segments[1]; 
        $this->render('quizz', [
            'active' => 'cours',
            'typeKana' => $typeKana
    
        ]);
    }

    public function quizzStart($pdo)
  {
      
      $uri = $_SERVER['REQUEST_URI'];

     
      $segments = explode('/', trim($uri, '/'));

      
      $typeKana = $segments[1] ?? 'hiragana'; 

   

      $mode = $_POST['mode'] ?? 'qcm';
      $categories = $_POST['categorie'] ?? [];
      $strCategories ="";

      


      $kanaModel = new Kana();
      $listeKana = [];

      foreach ($categories as $categorie) {
          $listeKana = array_merge($listeKana, $kanaModel->getByTypeAndCategory($pdo, $typeKana, $categorie));
          
        }

        if (!empty($categories)) {
            $categories = array_unique($categories);
            $strCategories = implode(', ', $categories);
        }
      $_SESSION['categories'] = $strCategories;
      shuffle($listeKana);
      $_SESSION['listeHiragana'] = $listeKana;
      $_SESSION['quiz_token'] = bin2hex(random_bytes(16));
      $this->render('quizzStart', [
          'mode' => $mode,
          'listeKana' => $listeKana,
          'typeKana' => $typeKana,
          'active' => 'cours',
          'quiz_token' => $_SESSION['quiz_token']
      ]);
  }

    public function quizzResultats($pdo)
  {
    $uri = $_SERVER['REQUEST_URI'];

     
      $segments = explode('/', trim($uri, '/'));

      
      $typeKana = $segments[1]; 
      
      $userId = null;
      if (isset($_SESSION['user'])) {
          $userId = $_SESSION['user']['id'];
      }

      $mode = ($_POST['qcm'] ?? false) ? 'qcm' : 'saisie';
      

      $reponses = $_POST['qcm'] ?? $_POST['saisie'];
      $total = count($reponses);

    $categorieQuiz = $_SESSION['categories'];
    
   

$resultats = [];
$bonnes = 0;


$listeKanaIndexed = [];
foreach ($_SESSION['listeKana'] as $k) {
    $listeKanaIndexed[$k['kana']] = $k;
}

    foreach ($reponses as $kana => $romaji) {
        if (!isset($listeKanaIndexed[$kana])) {
            continue; 
        }
    
        $k = $listeKanaIndexed[$kana];
        $correct = $k['romaji'] === $romaji;
    
        $resultats[$kana] = [
            'reponse' => $romaji,
            'romaji' => $k['romaji'],
            'correct' => $correct,
            'categorie' => $k['categorie'] 
        ];
    
        if ($correct) $bonnes++;
    }


    if ($userId !== null && isset($_POST['token'], $_SESSION['quiz_token']) && $_POST['token'] === $_SESSION['quiz_token']) {
        $this->kanaModel->sendResultat($pdo, $userId, $typeKana, $mode, $bonnes, $total, $resultats, $categorieQuiz);
        unset($_SESSION['quiz_token']); 
    }

      $this->render('quizzResultats', [
        'resultats' => $resultats,
          'score' => $bonnes,
          'total' => $total,
          'mode' => $mode,
          'typeKana' => $typeKana
      ]);
  }


}