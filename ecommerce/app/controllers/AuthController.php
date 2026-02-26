<?php
/**
 * Controlador de Autenticación (login, registro, logout)
 */
class AuthController extends Controller
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Mostrar formulario de login
     */
    public function loginForm(): void
    {
        if ($this->getUserId()) {
            $this->redirect('/perfil');
            return;
        }
        $this->render('usuarios/login', ['pageTitle' => 'Iniciar Sesión']);
    }

    /**
     * Procesar login
     */
    public function login(): void
    {
        $email = trim($this->post('email', ''));
        $password = $this->post('password', '');

        if (empty($email) || empty($password)) {
            $this->flash('danger', 'Todos los campos son obligatorios');
            $this->redirect('/login');
            return;
        }

        $usuario = $this->usuarioModel->autenticar($email, $password);

        if ($usuario) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'];

            $this->flash('success', '¡Bienvenido, ' . $usuario['nombre'] . '!');

            if ($usuario['rol'] === 'admin') {
                $this->redirect('/admin/dashboard');
            } else {
                $this->redirect('/productos');
            }
        } else {
            $this->flash('danger', 'Email o contraseña incorrectos');
            $this->redirect('/login');
        }
    }

    /**
     * Mostrar formulario de registro
     */
    public function registroForm(): void
    {
        if ($this->getUserId()) {
            $this->redirect('/perfil');
            return;
        }
        $this->render('usuarios/registro', ['pageTitle' => 'Crear Cuenta']);
    }

    /**
     * Procesar registro
     */
    public function registro(): void
    {
        $nombre = trim($this->post('nombre', ''));
        $email = trim($this->post('email', ''));
        $password = $this->post('password', '');
        $confirmar = $this->post('confirmar_password', '');

        // Validaciones
        if (empty($nombre) || empty($email) || empty($password)) {
            $this->flash('danger', 'Todos los campos son obligatorios');
            $this->redirect('/registro');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('danger', 'Email no válido');
            $this->redirect('/registro');
            return;
        }

        if (strlen($password) < 6) {
            $this->flash('danger', 'La contraseña debe tener al menos 6 caracteres');
            $this->redirect('/registro');
            return;
        }

        if ($password !== $confirmar) {
            $this->flash('danger', 'Las contraseñas no coinciden');
            $this->redirect('/registro');
            return;
        }

        $id = $this->usuarioModel->crear($nombre, $email, $password);

        if ($id) {
            // Auto-login después del registro
            $usuario = $this->usuarioModel->getById($id);
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'];

            $this->flash('success', '¡Cuenta creada exitosamente!');
            $this->redirect('/productos');
        } else {
            $this->flash('danger', 'El email ya está registrado');
            $this->redirect('/registro');
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout(): void
    {
        session_destroy();
        session_start();
        $this->flash('success', 'Sesión cerrada correctamente');
        $this->redirect('/login');
    }

    /**
     * Ver perfil del usuario
     */
    public function perfil(): void
    {
        $this->requireLogin();

        $usuario = $this->usuarioModel->getById($this->getUserId());

        $this->render('usuarios/perfil', [
            'usuario'   => $usuario,
            'pageTitle' => 'Mi Perfil',
        ]);
    }

    /**
     * Actualizar perfil
     */
    public function actualizarPerfil(): void
    {
        $this->requireLogin();

        $nombre = trim($this->post('nombre', ''));
        $email = trim($this->post('email', ''));

        if (empty($nombre) || empty($email)) {
            $this->flash('danger', 'Nombre y email son obligatorios');
            $this->redirect('/perfil');
            return;
        }

        $this->usuarioModel->actualizarPerfil($this->getUserId(), $nombre, $email);
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_email'] = $email;

        $this->flash('success', 'Perfil actualizado correctamente');
        $this->redirect('/perfil');
    }
}
