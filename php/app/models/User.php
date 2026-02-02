<?php 
    require_once(__DIR__ . "/../../config/connexionDB.php");
class User{
    private $id;
    private $username;
    private $email;
    private $password;
    private $role;
    private $avatar;
    private $created_at;
    private $updated_at;
    private $last_login;
    private $status;



    public function verifLogin($pdo, $login){
        $sql = "SELECT * FROM users WHERE username = :login OR email = :login";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':login', $login, PDO::PARAM_STR);

        $stmt->execute();

        return  $stmt->fetch(PDO::FETCH_ASSOC);
        
    }
        public function verifMDP($pdo, $username ,$mdp){
        $sql = "SELECT * FROM users WHERE username = :login AND mdp = :mdp";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':mdp', $mdp, PDO::PARAM_STR);
        $stmt->execute();

        return  $stmt->fetch(PDO::FETCH_ASSOC);
        
    }
        public function checkEmail($pdo, $email) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            return $stmt->fetch() !== false;
        }

        public function checkUsername($pdo, $username) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            return $stmt->fetch() !== false;
        }
        public function seConnecter($pdo, $login, $mdp){
            $error="";
            $user = $this->verifLogin($pdo, $login);
            if (!$user) {       
                $error = "Utilisateur inexistant.";
                return $error;
            }

            if(!password_verify($mdp, $user['password'])){
                    $error = "Mot de passe erroné.";
                    return $error;
            }

              if (!$user['is_active']) {
                $error = "Votre compte n’est pas activé. Vérifiez votre boîte mail. <br> <a href='http://localhost:8200/activation'>Cliquez-ici pour redemandez un lien d'activation.</a>";
                return $error;
            }
            $update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
            $update->execute(['id' => $user['id']]);
            return $user;
        }
        
        public function sInscrire($pdo, $user){

            try{
                $username = $user['username'];
                $email = $user['email'];
                $password = $user['password'];
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $token_activation = bin2hex(random_bytes(32));

                $stmt = $pdo->prepare("INSERT INTO `users` (`username`, `email`, `password`, `created_at`, token_activation) VALUES (:username, :email, :hash, NOW(), :token_activation)");
                $result = $stmt->execute([
                 'username' => $user['username'],
                 'email'    => $user['email'],
                 'hash'     => $hash,
                 'token_activation' => $token_activation
                ]);
                        if ($result) {
                            return $token_activation; 
                        } else {
                            return false;
                        }

            }catch(PDOException $e){
                    echo "Erreur lors de l'inscription : " . $e->getMessage();
                    return false;
            }
    

        }


        

    public static function findInactiveByEmail($pdo, $email) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND is_active = 0");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public static function findInactiveByToken($pdo, $token) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE token_activation = :token AND is_active = 0");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch();
    }

    public static function activate($pdo, $id) {
        $stmt = $pdo->prepare("UPDATE users SET is_active = 1, token_activation = '' WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    public static function findByEmail($pdo, $email) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public static function storeResetToken($pdo, $id, $token, $expires) {
        $stmt = $pdo->prepare("UPDATE users SET token_reset = :token, reset_expires_at = :expires WHERE id = :id");
        return $stmt->execute([
            'token' => $token,
            'expires' => $expires,
            'id' => $id
        ]);
    }

    public static function findByResetToken($pdo, $token) {
        $stmt = $pdo->prepare("SELECT id, reset_expires_at FROM users WHERE token_reset = :token");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch();
    }

    public static function updatePassword($pdo, $id, $hashedPassword) {
        $stmt = $pdo->prepare("UPDATE users SET password = :password, token_reset = NULL, reset_expires_at = NULL WHERE id = :id");
        return $stmt->execute([
            'password' => $hashedPassword,
            'id' => $id
        ]);
    }


    public function loadResultatsQuizz($pdo, $id){
            $sql = "SELECT * FROM quiz_resultats WHERE user_id = :id ORDER BY date_quiz DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id' => $id,
                
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   public function loadMessages($pdo, $id_user) {
       $sql = "
         SELECT 
             forummessage.*, 
             forumthread.titre, 
             forumthread.id_categorie
         FROM forummessage
         INNER JOIN forumthread ON forummessage.id_thread = forumthread.id
         WHERE forummessage.id_user = :id_user
         ORDER BY forummessage.date DESC
        ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id_user' => $id_user,
                
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
        public function changePassword($pdo, $username, $currentMDP, $newMDP, $confirmNewMDP)
        {
        
        
        
            $sql = "SELECT password FROM users WHERE username = :username";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
            if (!$user) {
                return "Utilisateur introuvable.";
            }
        
        
            if (!password_verify($currentMDP, $user['password'])) {
                return "Le mot de passe actuel renseigné est incorrect.";
            }
        

            if ($newMDP !== $confirmNewMDP) {
                return "Le nouveau mot de passe et la confirmation ne correspondent pas.";
            }
        

            $regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/';
            if (!preg_match($regex, $newMDP)) {
                return "Le nouveau mot de passe ne respecte pas les critères de sécurité.";
            }
        
            $newHash = password_hash($newMDP, PASSWORD_DEFAULT);
        
            $updateSql = "UPDATE users SET password = :password WHERE username = :username";
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([
                'password' => $newHash,
                'username' => $username
            ]);
        
        
            return "Mot de passe modifié avec succès.";
        }
    public function loadMessagesAdmin($pdo, $filters = []) {
        if(!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'modo')) {
            return false;
        }
    
        $sql = "
            SELECT 
                forummessage.*,
                users.username, 
                forumthread.titre, 
                forumthread.id_categorie
            FROM forummessage
            INNER JOIN forumthread ON forummessage.id_thread = forumthread.id
            INNER JOIN users ON forummessage.id_user = users.id
            WHERE 1=1
        ";
    
        $params = [];
    
        if(!empty($filters['thread'])) {
            $sql .= " AND forumthread.titre LIKE :thread";
            $params[':thread'] = '%' . $filters['thread'] . '%';
        }
    
        if(!empty($filters['user'])) {
            $sql .= " AND users.username LIKE :user";
            $params[':user'] = '%' . $filters['user'] . '%';
        }
    
        if(!empty($filters['date'])) {
            $sql .= " AND DATE(forummessage.date) = :date";
            $params[':date'] = $filters['date'];
        }
    
        $sql .= " ORDER BY forummessage.date DESC";
    
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


      public function loadThreadsAdmin($pdo) {
          if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'modo')) {
                return false; 
            }

       $sql = "
         SELECT 
             forumthread.*,
             users.username, 
             forumcategorie.categorie 
            
         FROM forumthread
         INNER JOIN forumcategorie ON forumcategorie.id = forumthread.id_categorie
         INNER JOIN users ON forumthread.id_user = users.id
       
         ORDER BY forumthread.date_creation DESC
        ";
          $stmt = $pdo->query($sql); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
          public function loadUsersAdmin($pdo) {
          if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'modo')) {
                return false; 
            }

        $stmt = $pdo->prepare("
            SELECT id, username, role, created_at, last_login, status
            FROM users
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    

    }
    public function updateUserRole($pdo, $id_user, $role)
    {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET role = :role 
            WHERE id = :id_user
        ");
        $stmt->execute([
            ':role' => $role,
            ':id_user' => $id_user
        ]);
    }

    public function updateUserStatus($pdo, $id_user, $status)
    {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET status = :status 
            WHERE id = :id_user
        ");
        $stmt->execute([
            ':status' => $status,
            ':id_user' => $id_user
        ]);
    }
    public function deleteUser($pdo, $id_user)
    {

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id_user");
        return $stmt->execute([':id_user' => $id_user]);
    }

        function loadMessagesSignalesAdmin($pdo) {
            $sql = "
                SELECT 
                    s.id AS signalement_id,
                    fm.id AS message_id,
                    fm.contenu AS message_contenu,
                    u1.username AS auteur_message,
                    s.date AS date_signalement,
                    u2.username AS utilisateur_signalement,
                    s.raison AS raison_signalement,
                    s.statut AS statut_signalement
                FROM signalements s
                JOIN forummessage fm ON s.id_message = fm.id
                JOIN users u1 ON fm.id_user = u1.id      
                JOIN users u2 ON s.id_user = u2.id      
                ORDER BY s.date DESC
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

            public function updateSignalementStatus($pdo, $id_signalement, $statut)
            {
                $stmt = $pdo->prepare("
                    UPDATE signalements 
                    SET statut = :statut 
                    WHERE id = :id_signalement
                ");
                $stmt->execute([
                    ':statut' => $statut,
                    ':id_signalement' => $id_signalement
                ]);
            }
}







    

?>

