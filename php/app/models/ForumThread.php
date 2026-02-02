<?php 
class ForumThread{
    

	private $id;
    private $contenu;
    private $id_user;
    private $id_thread;
    private $date;


    public function findAllForThisCategory($pdo, $id_categorie)
    {
    $sql = "
        SELECT 
            forumthread.id,
            forumthread.titre,
            forumthread.date_creation,
            forumthread.id_categorie,
            forumthread.id_user,
            users.username,
            forumthread.pinned,
            forumthread.locked
        FROM 
            forumthread
        JOIN 
            users ON forumthread.id_user = users.id
        WHERE 
            forumthread.id_categorie = :id_categorie
        ORDER BY 
            forumthread.pinned DESC,  -- Les épinglés d'abord
            forumthread.date_creation DESC
    ";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_categorie', $id_categorie, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    public function derniersThreadsDeLaCategorie($pdo, $id_categorie)
    {
        $sql = "
              SELECT 
                  forumthread.*, 
                  users.username 
              FROM 
                  forumthread 
              JOIN 
                  users ON forumthread.id_user = users.id 
              WHERE 
                  forumthread.id_categorie = :id_categorie 
              ORDER BY 
                  forumthread.date_creation DESC 
              LIMIT 3
          ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_categorie', $id_categorie, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
        public function getThread($pdo, $id){
        $sql = "SELECT * FROM forumthread WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verouillerThread($pdo, $id_thread){


        $stmt = $pdo->prepare("
            UPDATE forumthread
            SET locked = 1
            WHERE id = :id_thread
        ");

        return $stmt->execute([
            ':id_thread' => $id_thread,
           
        ]);

    }
        public function rouvrirThread($pdo, $id_thread){


        $stmt = $pdo->prepare("
            UPDATE forumthread
            SET locked = 0
            WHERE id = :id_thread
        ");

        return $stmt->execute([
            ':id_thread' => $id_thread,
           
        ]);

    }

    public function addNouveauThread($pdo, $titre, $id_user, $id_categorie, $contenu)
    {
        $stmt = $pdo->prepare("
            INSERT INTO forumthread (titre, id_user, id_categorie, date_creation)
            VALUES (:titre, :id_user, :id_categorie, NOW())
        ");
        $thread = $stmt->execute([
            ':titre' => $titre,
            ':id_user' => $id_user,
            ':id_categorie' => $id_categorie
        ]);
        $id_thread = $pdo->lastInsertId();

        require_once('ForumMessage.php');
        $ForumMessageModel = new ForumMessage();
        $ForumMessageModel->sendMessageForum($pdo, $contenu, $id_user, $id_thread);
        return $id_thread;

    }
    public function pinThread($pdo, $id_thread){
         if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'modo')) {
                return false; 
            }   

        $stmt = $pdo->prepare("
            UPDATE forumthread
            SET pinned = 1
            WHERE id = :id_thread
        ");

        return $stmt->execute([
            ':id_thread' => $id_thread,
           
        ]);

    }
        public function unpinThread($pdo, $id_thread){
         if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'modo')) {
                return false; 
            }   

        $stmt = $pdo->prepare("
            UPDATE forumthread
            SET pinned = 0
            WHERE id = :id_thread
        ");

        return $stmt->execute([
            ':id_thread' => $id_thread,
           
        ]);

    }


}
?>