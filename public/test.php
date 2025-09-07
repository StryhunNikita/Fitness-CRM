<?php
try {
    new PDO("mysql:host=127.0.0.1;dbname=test", "root", "пароль");
    echo "OK\n";
} catch (PDOException $e) {
    echo $e->getMessage();
}
?> 