<?php
class HomeController extends Controller {
    public function index() {
        $this->view('home/index', ['title' => 'MC Envios']);
    }

    public function login() {
        $this->view('auth/login', ['csrf' => $this->csrf(), 'title'=>'Login']);
    }

    public function loginPost() {
        $this->checkCsrf();
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $user = User::findByEmail($email);
        if ($user && User::verifyPassword($pass, $user['password_hash'])) {
            $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
            $this->redirect('/admin');
        } else {
            $this->view('auth/login', ['csrf'=>$this->csrf(), 'error'=>'Credenciales inválidas', 'title'=>'Login']);
        }
    }

    public function register() {
        $this->view('auth/register', ['csrf'=>$this->csrf(), 'title'=>'Register']);
    }

    public function registerPost() {
        $this->checkCsrf();
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        if (!$name || !$email || !$pass) {
            return $this->view('auth/register', ['csrf'=>$this->csrf(), 'error'=>'Completa todos los campos', 'title'=>'Register']);
        }
        if (User::existsByEmail($email)) {
            return $this->view('auth/register', ['csrf'=>$this->csrf(), 'error'=>'El email ya existe', 'title'=>'Register']);
        }
        User::create($name, $email, $pass);
        $this->redirect('/login');
    }

    public function forgot() {
        $this->view('auth/forgot', ['csrf'=>$this->csrf(), 'title'=>'Forgot password']);
    }

    public function forgotPost() {
        $this->checkCsrf();
        // Aquí podrías generar token y enviar correo usando un modelo PasswordReset (opcional).
        $this->view('auth/forgot', ['csrf'=>$this->csrf(), 'ok'=>'Si el correo existe, enviamos instrucciones.', 'title'=>'Forgot password']);
    }

    public function logout() {
        session_destroy();
        $this->redirect('/');
    }
}
