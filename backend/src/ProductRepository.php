<?php
// backend/src/ProductRepository.php — усі SQL-запити до таблиці products

class ProductRepository
{
    private PDO $db;
    private string $imageBase;

    /**
     * @param PDO    $db        підключення до SQLite
     * @param string $imageBase адреса, до якої дописується шлях фото, напр. 'http://localhost:8000/'
     */
    public function __construct(PDO $db, string $imageBase)
    {
        $this->db = $db;
        $this->imageBase = $imageBase;
    }

    /**
     * Каталог. Необов'язкові фільтри: категорія (точний збіг) і пошук за частиною назви.
     * Значення передаються через prepared statements — захист від SQL-ін'єкцій.
     */
    public function all(string $category = '', string $q = ''): array
    {
        $sql = 'SELECT id, name, brand, year, price, category, image FROM products WHERE 1 = 1';
        $params = [];

        if ($category !== '') {
            $sql .= ' AND category = :category';
            $params[':category'] = $category;
        }
        if ($q !== '') {
            // екрануємо спецсимволи LIKE (% _ \), щоб пошук був буквальним
            $sql .= " AND name LIKE :q ESCAPE '\\'";
            $params[':q'] = '%' . addcslashes($q, '%_\\') . '%';
        }
        $sql .= ' ORDER BY sort_order, name';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $items = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $items[] = $this->format($row);
        }
        return $items;
    }

    /** Один автомобіль за id (slug) або null, якщо не знайдено. */
    public function find(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, brand, year, price, category, image FROM products WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->format($row) : null;
    }

    /** Унікальні категорії в порядку їх появи в каталозі. */
    public function categories(): array
    {
        $stmt = $this->db->query(
            'SELECT category FROM products GROUP BY category ORDER BY MIN(sort_order)'
        );
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Рядок БД → JSON-об'єкт (ті самі поля, що були в products.json у ЛР №2). */
    private function format(array $row): array
    {
        $image = (string) $row['image'];
        if (!preg_match('#^https?://#i', $image)) {
            $image = $this->imageBase . ltrim($image, '/');   // 'img/x.jpg' → 'http://localhost:8000/img/x.jpg'
        }

        return [
            'id'       => (string) $row['id'],
            'name'     => $row['name'],
            'brand'    => $row['brand'],
            'year'     => (int) $row['year'],
            'price'    => (int) $row['price'],
            'category' => $row['category'],
            'image'    => $image,
        ];
    }
}