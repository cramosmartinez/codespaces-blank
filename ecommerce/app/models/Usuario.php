<?php
/**
 * Modelo de Usuario
 */
class Usuario extends Model
{
    protected string $table = 'usuarios';

    /**
     * Registrar nuevo usuario
     */
    public function crear(string $nombre, string $email, string $password): ?int
    {
        if ($this->isMock()) {
            // Simular registro exitoso
            if ($this->getByEmail($email)) return null;
            return 99;
        }

        if ($this->getByEmail($email)) {
            return null;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nombre, email, password, rol) 
             VALUES (:nombre, :email, :password, 'cliente') 
             RETURNING id"
        );
        $stmt->execute([
            'nombre'   => htmlspecialchars($nombre),
            'email'    => filter_var($email, FILTER_SANITIZE_EMAIL),
            'password' => $hash,
        ]);

        $result = $stmt->fetch();
        return $result ? (int) $result['id'] : null;
    }

    /**
     * Buscar usuario por email
     */
    public function getByEmail(string $email): ?array
    {
        if ($this->isMock()) {
            foreach (MockData::usuarios() as $u) {
                if ($u['email'] === $email) return $u;
            }
            return null;
        }

        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Obtener usuario por ID
     */
    public function getById(int $id): ?array
    {
        if ($this->isMock()) {
            foreach (MockData::usuarios() as $u) {
                if ($u['id'] === $id) {
                    $r = $u;
                    unset($r['password']);
                    return $r;
                }
            }
            return null;
        }
        return parent::getById($id);
    }

    /**
     * Autenticar usuario
     */
    public function autenticar(string $email, string $password): ?array
    {
        $usuario = $this->getByEmail($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            unset($usuario['password']);
            return $usuario;
        }

        return null;
    }

    /**
     * Actualizar perfil del usuario
     */
    public function actualizarPerfil(int $id, string $nombre, string $email): bool
    {
        if ($this->isMock()) return true;

        $stmt = $this->db->prepare(
            "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id"
        );
        return $stmt->execute([
            'id'     => $id,
            'nombre' => htmlspecialchars($nombre),
            'email'  => filter_var($email, FILTER_SANITIZE_EMAIL),
        ]);
    }

    /**
     * Cambiar contraseña
     */
    public function cambiarPassword(int $id, string $newPassword): bool
    {
        if ($this->isMock()) return true;

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET password = :password WHERE id = :id"
        );
        return $stmt->execute(['id' => $id, 'password' => $hash]);
    }

    /**
     * Verificar si es admin
     */
    public function esAdmin(int $id): bool
    {
        if ($this->isMock()) {
            foreach (MockData::usuarios() as $u) {
                if ($u['id'] === $id) return $u['rol'] === 'admin';
            }
            return false;
        }

        $usuario = $this->getById($id);
        return $usuario && $usuario['rol'] === 'admin';
    }

    /**
     * Contar usuarios
     */
    public function count(string $where = ''): int
    {
        if ($this->isMock()) {
            if (strpos($where, 'cliente') !== false) {
                return count(array_filter(MockData::usuarios(), fn($u) => $u['rol'] === 'cliente'));
            }
            return count(MockData::usuarios());
        }
        return parent::count($where);
    }
}
