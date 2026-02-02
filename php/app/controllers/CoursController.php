<?php
    require_once(__DIR__ . "/../../core/AbstractController.php");
    require_once(__DIR__ . "/../models/Commentaire.php");

    class CoursController extends AbstractController {
    public function index() {
    
        
        $this->render('cours', ['active' => 'cours']);
    }
    public function hiragana($pdo) {
        $page = 'hiragana';
        $commentaires = $this->gestionCommentaires($pdo, $page);
        $this->render('hiragana', [
            
            'active' => 'cours',
            'commentaires' => $commentaires,
            'page' => $page
        ]);
    }

    public function katakana($pdo){
        
        $page = 'katakana';
        $commentaires = $this->gestionCommentaires($pdo, $page);
    
        $this->render('katakana', [
            
            'active' => 'cours',
            'commentaires' => $commentaires,
            'page' => $page
        ]);
    }

public function kanji($pdo)
{
    $page = 'kanji';

    $commentaires = $this->gestionCommentaires($pdo, $page);

    $this->render('kanji', [
        'active' => 'cours',
        'page' => $page,
        'commentaires' => $commentaires,
    ]);
}



    private function gestionCommentaires($pdo ,$page){
        $commentaire = new Commentaire();
        $commentaires = $commentaire->loadCommentaires($pdo, $page);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $commentaire->sendCommentaire($pdo, $_SESSION['user']['id'], $_POST['contenu'], $page);
            header('Location: /cours/' . $page);
            exit;
        }
        return $commentaires;
    }

}