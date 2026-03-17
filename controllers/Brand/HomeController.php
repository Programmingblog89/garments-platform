<?php
// controllers/Brand/HomeController.php
namespace Controllers\Brand;

use Models\Product;
use Models\Banner;

class HomeController extends BrandController {

    public function index(string $slug): void {
        $this->brandView('home.index', [
            'title'    => $this->tenant['brand_name'] ?? 'Home',
            'featured' => (new Product())->getFeatured(8),
            'banners'  => (new Banner())->getActive(),
        ]);
    }
}