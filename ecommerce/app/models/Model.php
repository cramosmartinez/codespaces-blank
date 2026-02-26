<?php
/**
 * Modelo base - Funcionalidad común para todos los modelos
 */
class Model
{
    protected ?PDO $db;
    protected string $table;
    protected bool $mockMode;

    public function __construct()
    {
        $this->mockMode = Database::isMock();
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Verificar si estamos en modo mock
     */
    protected function isMock(): bool
    {
        return $this->mockMode;
    }

    /**
     * Obtener todos los registros
     */
    public function getAll(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        if ($this->isMock()) return [];

        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$direction}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtener registro por ID
     */
    public function getById(int $id): ?array
    {
        if ($this->isMock()) return null;

        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Eliminar registro por ID
     */
    public function delete(int $id): bool
    {
        if ($this->isMock()) return true;

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Contar registros
     */
    public function count(string $where = ''): int
    {
        if ($this->isMock()) return 0;

        $sql = "SELECT COUNT(*) FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $stmt = $this->db->query($sql);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Paginación simple
     */
    public function paginate(int $page = 1, int $perPage = 12, string $where = '', array $params = []): array
    {
        if ($this->isMock()) {
            return ['data' => [], 'total' => 0, 'page' => $page, 'perPage' => $perPage, 'totalPages' => 0];
        }

        $offset = ($page - 1) * $perPage;

        $countSql = "SELECT COUNT(*) FROM {$this->table}";
        if ($where) {
            $countSql .= " WHERE {$where}";
        }
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => ceil($total / $perPage),
        ];
    }
}
