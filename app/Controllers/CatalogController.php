<?php
declare(strict_types=1);

class CatalogController
{
    public function category(array $params): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? AND type = 'product' AND is_active = 1 LIMIT 1");
        $stmt->execute([$params['slug'] ?? '']);
        $category = $stmt->fetch();

        if (!$category) {
            http_response_code(404);
            View::render('errors/404', ['code' => 404, 'title' => 'Category Not Found', 'message' => 'This product category could not be found.']);
            return;
        }

        $subStmt = $pdo->prepare('SELECT * FROM subcategories WHERE category_id = ? AND is_active = 1 ORDER BY sort_order ASC');
        $subStmt->execute([$category['id']]);
        $subcategories = $subStmt->fetchAll();

        $activeSubSlug = $_GET['sub'] ?? '';
        $sort = $_GET['sort'] ?? 'popular';
        $orderBy = match ($sort) {
            'price_asc' => 'p.selling_price ASC',
            'price_desc' => 'p.selling_price DESC',
            'newest' => 'p.id DESC',
            default => 'p.is_bestseller DESC, p.is_featured DESC, p.id DESC',
        };

        $sql = 'SELECT p.*, s.name AS sub_name FROM products p LEFT JOIN subcategories s ON p.subcategory_id = s.id WHERE p.category_id = ? AND p.is_active = 1';
        $bind = [$category['id']];
        if ($activeSubSlug !== '') {
            $sql .= ' AND s.slug = ?';
            $bind[] = $activeSubSlug;
        }
        $sql .= " ORDER BY {$orderBy}";

        $pStmt = $pdo->prepare($sql);
        $pStmt->execute($bind);
        $products = $pStmt->fetchAll();

        View::render('catalog/category', [
            'metaTitle' => $category['name'] . ' — Majdoors',
            'category' => $category,
            'subcategories' => $subcategories,
            'activeSubSlug' => $activeSubSlug,
            'sort' => $sort,
            'products' => $products,
        ]);
    }

    public function product(array $params): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug, s.name AS sub_name FROM products p JOIN categories c ON p.category_id = c.id LEFT JOIN subcategories s ON p.subcategory_id = s.id WHERE p.slug = ? AND p.is_active = 1 LIMIT 1');
        $stmt->execute([$params['slug'] ?? '']);
        $product = $stmt->fetch();

        if (!$product) {
            http_response_code(404);
            View::render('errors/404', ['code' => 404, 'title' => 'Product Not Found', 'message' => 'This product is no longer available.']);
            return;
        }

        $relStmt = $pdo->prepare('SELECT * FROM products WHERE category_id = ? AND id != ? AND is_active = 1 LIMIT 5');
        $relStmt->execute([$product['category_id'], $product['id']]);
        $related = $relStmt->fetchAll();

        View::render('catalog/product', [
            'metaTitle' => $product['title'] . ' — Majdoors',
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function servicesIndex(): void
    {
        $pdo = Database::getConnection();
        $categories = $pdo->query("SELECT * FROM categories WHERE type = 'service' AND is_active = 1 ORDER BY sort_order ASC")->fetchAll();
        $services = $pdo->query('SELECT s.*, c.name AS category_name, c.slug AS category_slug FROM services s JOIN categories c ON s.category_id = c.id WHERE s.is_active = 1 ORDER BY s.is_featured DESC, s.id ASC')->fetchAll();

        View::render('catalog/services', [
            'metaTitle' => 'Book Skilled Workforce & Home Services — Majdoors',
            'categories' => $categories,
            'activeCategory' => null,
            'services' => $services,
        ]);
    }

    public function servicesCategory(array $params): void
    {
        $pdo = Database::getConnection();
        $categories = $pdo->query("SELECT * FROM categories WHERE type = 'service' AND is_active = 1 ORDER BY sort_order ASC")->fetchAll();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? AND type = 'service' AND is_active = 1 LIMIT 1");
        $stmt->execute([$params['slug'] ?? '']);
        $activeCategory = $stmt->fetch();

        if (!$activeCategory) {
            http_response_code(404);
            View::render('errors/404', ['code' => 404, 'title' => 'Service Category Not Found', 'message' => 'This service category could not be found.']);
            return;
        }

        $sStmt = $pdo->prepare('SELECT s.*, c.name AS category_name, c.slug AS category_slug FROM services s JOIN categories c ON s.category_id = c.id WHERE s.category_id = ? AND s.is_active = 1 ORDER BY s.is_featured DESC, s.id ASC');
        $sStmt->execute([$activeCategory['id']]);
        $services = $sStmt->fetchAll();

        View::render('catalog/services', [
            'metaTitle' => $activeCategory['name'] . ' — Majdoors',
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'services' => $services,
        ]);
    }

    public function serviceDetail(array $params): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT s.*, c.name AS category_name, c.slug AS category_slug FROM services s JOIN categories c ON s.category_id = c.id WHERE s.slug = ? AND s.is_active = 1 LIMIT 1');
        $stmt->execute([$params['slug'] ?? '']);
        $service = $stmt->fetch();

        if (!$service) {
            http_response_code(404);
            View::render('errors/404', ['code' => 404, 'title' => 'Service Not Found', 'message' => 'This service could not be found.']);
            return;
        }

        View::render('catalog/service', [
            'metaTitle' => $service['title'] . ' — Majdoors',
            'service' => $service,
        ]);
    }

    public function search(): void
    {
        $q = trim($_GET['q'] ?? '');
        $products = [];
        $services = [];
        if ($q !== '') {
            $pdo = Database::getConnection();
            $like = '%' . $q . '%';
            $pStmt = $pdo->prepare('SELECT * FROM products WHERE is_active = 1 AND (title LIKE ? OR brand LIKE ? OR sku LIKE ?) LIMIT 30');
            $pStmt->execute([$like, $like, $like]);
            $products = $pStmt->fetchAll();

            $sStmt = $pdo->prepare('SELECT * FROM services WHERE is_active = 1 AND (title LIKE ? OR inclusions_text LIKE ?) LIMIT 20');
            $sStmt->execute([$like, $like]);
            $services = $sStmt->fetchAll();
        }

        View::render('catalog/search', [
            'metaTitle' => 'Search: ' . ($q ?: 'All') . ' — Majdoors',
            'query' => $q,
            'products' => $products,
            'services' => $services,
        ]);
    }
}
