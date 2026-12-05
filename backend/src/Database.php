<?php
// backend/src/Database.php — підключення до SQLite через PDO

class Database
{
    public static function connect(array $config): PDO
    {
        $file = $config['db_path'];

        // Без цієї перевірки PDO мовчки створив би порожній файл БД
        if (!is_file($file)) {
            throw new RuntimeException('Database file not found. Run: php backend/database/init.php');
        }

        $pdo = new PDO('sqlite:' . $file);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // помилки SQL → винятки
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // рядки як масиви ['name' => ...]

        return $pdo;
    }
}