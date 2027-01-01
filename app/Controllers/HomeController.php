<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $pdo = Database::getConnection();
        $banners = $pdo->query('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
        $productCats = $pdo->query("SELECT * FROM categories WHERE type = 'product' AND is_active = 1 ORDER BY sort_order ASC")->fetchAll();
        $serviceCats = $pdo->query("SELECT * FROM categories WHERE type = 'service' AND is_active = 1 ORDER BY sort_order ASC")->fetchAll();
        $featuredProducts = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1 AND p.is_featured = 1 ORDER BY p.id DESC LIMIT 12')->fetchAll();
        $bestsellers = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1 AND p.is_bestseller = 1 ORDER BY p.id ASC LIMIT 10')->fetchAll();
        $featuredServices = $pdo->query('SELECT s.*, c.name AS category_name FROM services s JOIN categories c ON s.category_id = c.id WHERE s.is_active = 1 ORDER BY s.is_featured DESC, s.id ASC LIMIT 8')->fetchAll();

        View::render('home/index', [
            'metaTitle' => get_setting('meta_title', 'Majdoors — Construction Materials & Skilled Services'),
            'banners' => $banners,
            'productCats' => $productCats,
            'serviceCats' => $serviceCats,
            'featuredProducts' => $featuredProducts,
            'bestsellers' => $bestsellers,
            'featuredServices' => $featuredServices,
        ]);
    }
}
