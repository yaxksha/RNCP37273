<?php 
class ForumMessage{
    

	private $id;
    private $contenu;
    private $id_user;
    private $id_thread;
    private $date;


    public function findAllForThisThread($pdo, $id_thread)
    {
              $sql = "
                SELECT 
                    forummessage.*, 
                    users.username 
                FROM 
                    forummessage 
                JOIN 
                    users ON forummessage.id_user = users.id 
                WHERE 
                    forummessage.id_thread = :id_thread 
                ORDER BY 
                    forummessage.date ASC
   
            ";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_thread', $id_thread, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    public function dernierMessageDuThread($pdo, $id_thread)
    {
            $sql = "
                SELECT 
                    forummessage.*, 
                    users.username 
                FROM 
                    forummessage 
                JOIN 
                    users ON forummessage.id_user = users.id 
                WHERE 
                    forummessage.id_thread = :id_thread 
                ORDER BY 
                    forummessage.date DESC 
                LIMIT 1
            ";


        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_thread', $id_thread, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function sendMessageForum($pdo, $contenu, $id_user, $id_thread)
    {
        $stmt = $pdo->prepare("
            INSERT INTO forummessage (contenu, id_user, id_thread, date)
            VALUES (:contenu, :id_user, :id_thread, NOW())
        ");
        $stmt->execute([
            ':contenu' => $contenu,
            ':id_user' => $id_user,
            ':id_thread' => $id_thread
        ]);
    }
        public function deleteMessageForum($pdo, $id_message, $id_user, $role)
        {
            if (!in_array($role, ['admin', 'modo'])) {
                $stmtCheck = $pdo->prepare("SELECT id_user FROM forummessage WHERE id = :id_message");
                $stmtCheck->execute([':id_message' => $id_message]);
                $owner = $stmtCheck->fetchColumn();
            
                if ($owner != $id_user) {
                    return false; 
                }
            }
        
            $stmt = $pdo->prepare("DELETE FROM forummessage WHERE id = :id_message");
            return $stmt->execute([':id_message' => $id_message]);
        }
        public function deleteMessageForumAdmin($pdo, $id_message)
        {
            $stmt = $pdo->prepare("
                UPDATE forummessage
                SET contenu = :contenu
                WHERE id = :id_message
            ");
        
            return $stmt->execute([
                ':contenu' => "Le contenu de ce message a été jugé inapproprié et a été supprimé par la modération.",
                ':id_message' => $id_message
            ]);
        }
        public function updateMessage($pdo, $id_message, $id_user, $contenu)
        {
            $contenu = trim($contenu);
        
            if (empty($id_message) || $contenu === '') {
                return false;
            }
        
            $stmt = $pdo->prepare("
                UPDATE forummessage
                SET contenu = :contenu
                WHERE id = :id_message
                AND id_user = :id_user
            ");
        
            return $stmt->execute([
                ':contenu' => $contenu,
                ':id_message' => $id_message,
                ':id_user' => $id_user
            ]);
        }
        public function signalerMessage($pdo, $id_message, $id_user, $raison)
        {
            $raison = trim($raison);

            if (empty($id_message) || empty($id_user) || $raison === '') {
                return false;
            }
        
            $stmt = $pdo->prepare("
                INSERT INTO signalements (id_message, id_user, raison)
                VALUES (:id_message, :id_user, :raison)
            ");
        
            return $stmt->execute([
                ':id_message' => $id_message,
                ':id_user' => $id_user,
                ':raison' => $raison
            ]);
        }
}
?>