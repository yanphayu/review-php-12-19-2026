<?php

class CON extends PDO
{

    public function __construct(
        string $host,
        string $db,
        string $user,
        string $pass
    ) {
        $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

        $option = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        parent::__construct($dsn, $user, $pass, $option);
    }

    public function run(string $sql, array $param = [])
    {
        $stmt = $this->prepare($sql);
        $stmt->execute($param);
        return $stmt;
    }
}

$con = new CON('localhost', 'php_db', 'root', '1234');
$users = $con->run('select * from users')->fetchAll();
foreach ($users as $user) {
    echo "{$user['user_id']} : {$user['user_name']}<br>";
}
