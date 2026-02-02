<?php 
    require_once(__DIR__ . "/../../config/connexionDB.php");
class Commentaire{
    private $id;
    private $id_user;
    private $cours;
    private $contenu;
    private $date;




    public function loadCommentaires($pdo, $page){

     $sql = "SELECT *, users.username FROM commentaires 
     INNER JOIN users on commentaires.id_user = users.id
     WHERE cours = :page ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'page' => $page,
            
        ]);
     return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    }

    public function sendCommentaire($pdo, $userId, $contenu, $page){
         $stmt = $pdo->prepare("
             INSERT INTO commentaires (id_user, cours, contenu)
             VALUES (:userId, :page, :contenu)
         ");

         $stmt->execute([
             'userId' => $userId,
             'page' => $page,
             'contenu' => $contenu,
         ]);
        }
    
    public function deleteCommentaire($pdo, $id){
        $sql = "DELETE FROM commentaires WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

    





    

?>

