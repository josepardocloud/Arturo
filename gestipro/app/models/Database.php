<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset;
    public $conn;

    public function __construct() {
        // Cargar configuración desde env.php
        $this->host = DB_HOST;
        $this->db_name = DB_NAME;
        $this->username = DB_USER;
        $this->password = DB_PASS;
        $this->charset = 'utf8mb4';
        $this->conn = null;
    }

    public function getConnection() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch(PDOException $exception) {
            error_log("Error de conexión: " . $exception->getMessage());
            throw new Exception("Error de conexión a la base de datos");
        }
        return $this->conn;
    }

    public function query($sql, $params = []) {
        try {
            $stmt = $this->getConnection()->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $exception) {
            error_log("Error en consulta: " . $exception->getMessage() . " - SQL: " . $sql);
            throw new Exception("Error en la consulta a la base de datos");
        }
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    public function fetchColumn($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchColumn();
    }

    public function lastInsertId() {
        return $this->getConnection()->lastInsertId();
    }

    public function beginTransaction() {
        return $this->getConnection()->beginTransaction();
    }

    public function commit() {
        return $this->getConnection()->commit();
    }

    public function rollBack() {
        return $this->getConnection()->rollBack();
    }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $this->query($sql, $data);
        
        return $this->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = []) {
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "$column = :$column";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE $table SET $setClause WHERE $where";
        $params = array_merge($data, $whereParams);
        
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function count($table, $where = '1', $params = []) {
        $sql = "SELECT COUNT(*) FROM $table WHERE $where";
        return $this->fetchColumn($sql, $params);
    }

    public function exists($table, $where, $params = []) {
        return $this->count($table, $where, $params) > 0;
    }

    // Métodos para operaciones específicas del sistema
    public function search($table, $columns, $searchTerm, $where = '1', $params = [], $limit = 10) {
        $searchConditions = [];
        $searchParams = [];
        
        foreach ($columns as $column) {
            $searchConditions[] = "$column LIKE ?";
            $searchParams[] = "%$searchTerm%";
        }
        
        $searchClause = implode(' OR ', $searchConditions);
        $sql = "SELECT * FROM $table WHERE ($searchClause) AND ($where) LIMIT ?";
        
        $allParams = array_merge($searchParams, $params, [$limit]);
        return $this->fetchAll($sql, $allParams);
    }

    public function paginate($sql, $params = [], $page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        // Contar total
        $countSql = "SELECT COUNT(*) as total FROM ($sql) as count_table";
        $total = $this->fetchColumn($countSql, $params);
        
        // Obtener datos paginados
        $paginationSql = $sql . " LIMIT $perPage OFFSET $offset";
        $data = $this->fetchAll($paginationSql, $params);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    // Método para backup de base de datos
    public function backup($backupPath) {
        try {
            $command = "mysqldump --user={$this->username} --password={$this->password} --host={$this->host} {$this->db_name} > {$backupPath}";
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0) {
                throw new Exception("Error al crear backup");
            }
            
            return true;
        } catch (Exception $e) {
            error_log("Error en backup: " . $e->getMessage());
            return false;
        }
    }

    // Método para restaurar base de datos
    public function restore($backupPath) {
        try {
            $command = "mysql --user={$this->username} --password={$this->password} --host={$this->host} {$this->db_name} < {$backupPath}";
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0) {
                throw new Exception("Error al restaurar backup");
            }
            
            return true;
        } catch (Exception $e) {
            error_log("Error en restore: " . $e->getMessage());
            return false;
        }
    }

    public function __destruct() {
        $this->conn = null;
    }
}
?>