<?php
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $dbh;
    private $stmt;
    
    public function __construct() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8";
            $this->dbh = new PDO($dsn, $this->user, $this->pass);
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Database Error");
        }
    }
    
    public function query($sql) { $this->stmt = $this->dbh->prepare($sql); }
    public function bind($p, $v, $t = null) { 
        if (is_null($t)) {
            if (is_int($v)) $t = PDO::PARAM_INT;
            elseif (is_bool($v)) $t = PDO::PARAM_BOOL;
            elseif (is_null($v)) $t = PDO::PARAM_NULL;
            else $t = PDO::PARAM_STR;
        }
        $this->stmt->bindValue($p, $v, $t);
    }
    public function execute() { return $this->stmt->execute(); }
    public function resultSet() { $this->execute(); return $this->stmt->fetchAll(PDO::FETCH_ASSOC); }
    public function single() { $this->execute(); return $this->stmt->fetch(PDO::FETCH_ASSOC); }
    public function rowCount() { return $this->stmt->rowCount(); }
    public function lastInsertId() { return $this->dbh->lastInsertId(); }
}
?>