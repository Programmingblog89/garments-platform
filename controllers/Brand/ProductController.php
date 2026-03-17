<?php
// controllers/Brand/ProductController.php
namespace Controllers\Brand;

use Models\Product;
use Models\Category;

class ProductController extends BrandController {

    private Product  $productModel;
    private Category $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->productModel  = new Product();
        $this->categoryModel = new Category();
    }

    public function index(string $slug): void {
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $search     = trim($_GET['q'] ?? '');
        $sort       = $_GET['sort'] ?? 'newest';

        $products = $search
            ? $this->productModel->search($search, $categoryId)
            : $this->productModel->getAll();

        usort($products, fn($a, $b) => match ($sort) {
            'price_asc'  => $a['price'] <=> $b['price'],
            'price_desc' => $b['price'] <=> $a['price'],
            'name'       => strcmp($a['name'], $b['name']),
            default      => strtotime($b['created_at']) <=> strtotime($a['created_at']),
        });

        $currentCategory = $categoryId ? $this->categoryModel->find($categoryId) : null;

        $this->brandView('products.index', [
            'title'           => $currentCategory ? $currentCategory['name'] : 'All Products',
            'products'        => $products,
            'currentCategory' => $currentCategory,
            'search'          => $search,
            'sort'            => $sort,
        ]);
    }

    public function show(string $slug, string $pslug): void {
        $product = $this->productModel->findBySlug($pslug);
        if (!$product) {
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
            return;
        }
        $product = $this->productModel->getWithImages($product['id']);
        $all     = $this->productModel->getAll();
        $related = array_slice(array_values(array_filter($all,
            fn($p) => $p['category_id'] == $product['category_id'] && $p['id'] != $product['id']
        )), 0, 4);

        $this->brandView('products.show', [
            'title'   => $product['name'],
            'product' => $product,
            'related' => $related,
        ]);
    }
}