<?php
// PHP info
echo '<h1>PHP Info</h1>';
phpinfo();

// MySQL 连接测试
echo '<h1>MySQL Connection Test</h1>';
$host = 'db8'; // 注意：这里使用 docker-compose 中定义的服务名 'db'
$db   = 'my_databmy_database8ase';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     echo "<h2>Success: Connected to MySQL 8.0!</h2>";
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>