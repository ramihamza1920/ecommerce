
<?php

// fichier pour verification de login et registre remplisation des champs et aussi ken email existe ou non 


require_once BASE_PATH . 'models/User.php';

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'user';

            // Validation simple
            if (empty($email) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } elseif ($this->user->emailExists($email)) {
                $error = "Cet email est déjà utilisé.";
            } else {
                if ($this->user->register($email, $password, $role)) {
                    header('Location: /ecommerce/public/auth/login');
                    exit;
                } else {
                    $error = "Une erreur est survenue lors de l'inscription.";
                }
            }
        }
        require_once BASE_PATH . 'views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Validation simple
            if (empty($email) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } else {
                $user = $this->user->login($email, $password);
                if ($user) {
                    // Stocker les informations de l'utilisateur dans la session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_role'] = $user['role'];
                    header('Location: /ecommerce/public/products');
                    exit;
                } else {
                    $error = "Email ou mot de passe incorrect.";
                }
            }
        }
        require_once BASE_PATH . 'views/auth/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /ecommerce/public/auth/login');
        exit;
    }
}
?>