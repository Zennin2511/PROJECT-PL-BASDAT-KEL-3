<?php
/**
 * Koneksi Database PDO Wrapper untuk sr_laundry
 */
class Database
{
    private string $host = DB_HOST;
    private string $user = DB_USER;
    private string $pass = DB_PASS;
    private string $dbName = DB_NAME;

    private ?PDO $dbh = null;
    private ?PDOStatement $stmt = null;
    private ?string $connectionError = null;

    public function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_PERSISTENT => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->connectionError = $e->getMessage();
        }
    }

    public function isConnected(): bool
    {
        return $this->dbh !== null;
    }

    public function getError(): ?string
    {
        return $this->connectionError;
    }

    public function query(string $sql): self
    {
        if (!$this->dbh) {
            throw new RuntimeException('Koneksi database belum tersedia: ' . ($this->connectionError ?? 'Unknown error'));
        }
        $this->stmt = $this->dbh->prepare($sql);
        return $this;
    }

    public function bind(string $param, mixed $value, ?int $type = null): self
    {
        if ($type === null) {
            $type = match (true) {
                is_int($value) => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                is_null($value) => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };
        }
        $this->stmt->bindValue($param, $value, $type);
        return $this;
    }

    public function execute(): bool
    {
        return $this->stmt->execute();
    }

    public function resultSet(): array
    {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    public function single(): array|false
    {
        $this->execute();
        return $this->stmt->fetch();
    }

    public function rowCount(): int
    {
        return $this->stmt->rowCount();
    }
}
