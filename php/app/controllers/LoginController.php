<?php

require_once(__DIR__ . "/../models/User.php");
require_once(__DIR__ . "/../../core/AbstractController.php");

class LoginController extends AbstractController {
    
    public function login($pdo) {
        if (isset($_SESSION['user'])) {
            header('Location: /dashboard');
            exit;
         
        }
   
        $erreur = null;
        $message = null;
        $deconnexion = null;
        if(isset($_SESSION['deconnexion'])){
            $deconnexion = $_SESSION['deconnexion'];
            unset($_SESSION['deconnexion']);
        }
        if (isset($_SESSION['inscription'])) {
            $message = $_SESSION['inscription'];
            unset($_SESSION['inscription']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
           
            $login = trim($_POST['login']);
            $password = $_POST['password'];

            $user = new User();
            $verif = $user->seConnecter($pdo, $login, $password);
            if (is_string($verif)) {
                $erreur = $verif;
            } else {
                $_SESSION['user'] = $verif;
                header('Location: /dashboard');
    
                exit;
            }
        }


        $this->render('login', [
            'erreur' => $erreur,
            'message' => $message,
            'deconnexion' => $deconnexion
        ]);
    }
     public function signup($pdo) {
        $username = null;
        $email= null;
        if (isset($_SESSION['user'])) {
            header('Location: /dashboard');
            exit;
        }

            $erreur = null;
            $inscription = null;
              if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            
                require_once '../app/models/User.php';
                $user = new User();
                $username         = trim($_POST['username']);
                $email            = trim($_POST['email']);
                $password         = $_POST['password'];
                $confirmPassword  = $_POST['confirmPassword'];

            
                if( $password !== $confirmPassword){
                  $erreur = "Mot de passe non conforme au mot de passe de confirmation.";
                
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                 $erreur = "Adresse email invalide.";
                }
                if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password)) {
                  $erreur = "Le mot de passe doit contenir au moins 6 caractères, avec une majuscule, une minuscule, un chiffre et un caractère spécial.";
                }

            
                if ($user->checkEmail($pdo,$email)) {
                    $erreur = "Cette adresse e-mail est déjà utilisée.";

                }
            
                if ($user->checkUsername($pdo,$username)) {
                    $erreur = "Ce pseudo est déjà utilisée.";

                }
                if($erreur == null){
                
                    $user = new User();
                    $inscription = $user->sInscrire($pdo, [
                        'username' => $username,
                        'email'    => $email,
                        'password' => $password
                    ]);
                  if($inscription){
                    $token = $inscription;
                    $activation_link = "http://localhost:8200/activation?token=$token"; 
                    $to = $email;
                    $subject = "Activez votre compte";
                    $message = "
                        <p>Bienvenue $username,</p>
                        <p>Dernière étape pour nous rejoindre.</p>
                        <p>Clique sur ce lien pour activer ton compte :</p>
                        <p><a href=\"$activation_link\">Activer mon compte</a></p>
                        <p>Si vous n'avez pas demandé cela, ignorez ce message.</p>
                    ";        
                    require_once '../app/models/Mail.php';
                
                    if (Mail::send($to, $subject, $message)) {
                        $_SESSION['inscription'] = 'Inscription réussie ! Vérifiez vos e-mails pour activer votre compte.';
                        header('Location: /login');
                        exit;
                    } else {

                        $_SESSION['erreur'] = 'Une erreur est survenue lors de l’envoi de l’email. Veuillez réessayer.';
                        header('Location: /signup');
                        exit;
                    }
                  }
              
                }
            
            
              }
          
            $this->render('signup', [
                'erreur' => $erreur,
                'inscription' => $inscription,
                'username' => $username,
                'email' => $email
            ]);
  }

      public function deconnexion() {
    
        
        $this->render('deconnexion');
    }

            public function resetMotDePasse($pdo) {
            $token = $_GET['token'] ?? null;
            $erreur = null;
            $success = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $user = new User();
                if (!$token) {
            
                    $email = trim($_POST['email']);
                    $user = User::findByEmail($pdo, $email);

                    if ($user) {
                        $tokenGen = bin2hex(random_bytes(32));
                        $expires = (new DateTime('now', new DateTimeZone('UTC')))->modify('+1 hour')->format('Y-m-d H:i:s');
                        User::storeResetToken($pdo, $user['id'], $tokenGen, $expires);

                        $reset_link = "http://localhost:8200/resetMotDePasse?token=$tokenGen";
                        $subject = "Réinitialisation de votre mot de passe";
                        $message = "
                            <p>Bonjour {$user['username']},</p>
                            <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
                            <p><a href=\"$reset_link\">Réinitialiser mon mot de passe</a></p>
                            <p>Ce lien expirera dans 1 heure.</p>
                        ";

                        require_once '../app/models/Mail.php';
                        if (Mail::send($email, $subject, $message)) {
                            $success = "Un email de réinitialisation a été envoyé si l'adresse existe.";
                        } else {
                            $erreur = "Erreur lors de l'envoi de l'email.";
                        }
                    } else {
                        $success = "Un email de réinitialisation a été envoyé si l'adresse existe.";
                    }

                } else {
            
                    $password = $_POST['password'];
                    $confirmPassword = $_POST['confirmPassword'];

                    if ($password !== $confirmPassword) {
                        $erreur = "Le mot de passe ne correspond pas.";
                    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password)) {
                        $erreur = "Le mot de passe doit contenir une majuscule, minuscule, chiffre, caractère spécial, et 6+ caractères.";
                    } else {
                        $user = User::findByResetToken($pdo, $token);

                        if ($user) {
                            $now = new DateTime('now', new DateTimeZone('UTC'));
                            $expires = new DateTime($user['reset_expires_at'], new DateTimeZone('UTC'));

                            if ($now > $expires) {
                                $erreur = "Le lien a expiré.";
                            } else {
                                $hashed = password_hash($password, PASSWORD_DEFAULT);
                                User::updatePassword($pdo, $user['id'], $hashed);
                                $success = "Mot de passe mis à jour.";
                            }
                        } else {
                            $erreur = "Token invalide.";
                        }
                    }
                }
            }

            $this->render('resetMotDePasse', [
                'token' => $token,
                'erreur' => $erreur,
                'success' => $success
            ]);
        }
    public function activation() {
        $this->render('activation', ['active' => 'login']);
    }

    public function sendActivationEmail($pdo) {
        if (isset($_POST['email'])) {
            $email = $_POST['email'];
            $user = User::findInactiveByEmail($pdo, $email);

            if ($user) {
                $token = $user['token_activation'];
                $username = $user['username'];
                $activation_link = "http://localhost:8200/activation?token=$token"; 
                $to = $email;
                $subject = "Activez votre compte";
                $message = "
                    <p>Bienvenue $username,</p>
                    <p>Dernière étape pour nous rejoindre.</p>
                    <p>Cliquez sur ce lien pour activer votre compte :</p>
                    <p><a href=\"$activation_link\">Activer mon compte</a></p>
                    <p>Si vous n'avez pas demandé cela, ignorez ce message.</p>
                ";        

                require_once '../app/models/Mail.php';
                if (Mail::send($to, $subject, $message)) {
                    $_SESSION['inscription'] = 'Inscription réussie ! Vérifiez vos e-mails pour activer votre compte.';
                    header('Location: /login');
                    exit;
                } else {
                    $_SESSION['erreur'] = 'Une erreur est survenue lors de l’envoi de l’email. Veuillez réessayer.';
                    header('Location: /signup');
                    exit;
                }
            } else {
                $_SESSION['erreur'] = "Aucun compte inactif trouvé avec cet e-mail.";
                header('Location: /signup');
                exit;
            }
        }
    }


    public function activateAccount($pdo) {
        if (isset($_GET['token'])) {
            $token = $_GET['token'];
            $user = User::findInactiveByToken($pdo, $token);
        
            if ($user) {
                $id = $user['id'];
                User::activate($pdo, $id);
                $_SESSION['inscription'] = "Compte activé, veuillez vous connecter.";
                header('Location: /login');
                exit;
            } else {
                $_SESSION['erreur'] = "Token invalide, ou compte déjà activé.";
                header('Location: /activation');
                exit;
            }
        }
    }

}
