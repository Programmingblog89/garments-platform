<?php
// controllers/Brand/CartController.php
namespace Controllers\Brand;

use Models\Product;

class CartController extends BrandController {

    private string $cartKey;

    public function __construct() {
        parent::__construct();
        $this->cartKey = 'cart_' . TENANT_ID;
        if (!isset($_SESSION[$this->cartKey])) {
            $_SESSION[$this->cartKey] = [];
        }
    }

    public function index(string $slug): void {
        $cart = $_SESSION[$this->cartKey];
        $this->brandView('cart.index', [
            'title' => 'Shopping Cart',
            'cart'  => $cart,
            'total' => $this->cartTotal($cart),
        ]);
    }

    public function add(string $slug): void {
        if (!$this->isPost()) { $this->redirect('/' . $slug . '/cart'); return; }

        $productId = (int)($_POST['product_id'] ?? 0);
        $variantId = (int)($_POST['variant_id'] ?? 0) ?: null;
        $qty       = max(1, (int)($_POST['quantity'] ?? 1));

        $product = (new Product())->find($productId);
        if (!$product) {
            $this->jsonOrRedirect(['success' => false, 'message' => 'Product not found.'], '/' . $slug);
            return;
        }

        $key   = $productId . '_' . ($variantId ?? 0);
        $cart  = $_SESSION[$this->cartKey];
        $price = (float)($product['sale_price'] ?? $product['price']);

        $variantInfo = null;
        if ($variantId) {
            $db   = \Core\DatabaseManager::getBrandConnection();
            $stmt = $db->prepare("SELECT * FROM product_variants WHERE id = ? AND product_id = ?");
            $stmt->execute([$variantId, $productId]);
            $variant = $stmt->fetch();
            if ($variant) {
                $price = $variant['price'] ?? $price;
                $parts = [];
                if ($variant['size'])  $parts[] = 'Size: '  . $variant['size'];
                if ($variant['color']) $parts[] = 'Color: ' . $variant['color'];
                $variantInfo = implode(' | ', $parts);
            }
        }

        $db   = \Core\DatabaseManager::getBrandConnection();
        $stmt = $db->prepare("SELECT image_path FROM product_images WHERE product_id = ? AND is_primary = 1 LIMIT 1");
        $stmt->execute([$productId]);
        $img  = $stmt->fetchColumn();

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $qty;
        } else {
            $cart[$key] = [
                'product_id'   => $productId,
                'variant_id'   => $variantId,
                'name'         => $product['name'],
                'variant_info' => $variantInfo,
                'price'        => $price,
                'image'        => $img ?: null,
                'quantity'     => $qty,
            ];
        }

        $_SESSION[$this->cartKey] = $cart;
        $this->jsonOrRedirect([
            'success'    => true,
            'message'    => 'Added to cart!',
            'cart_count' => $this->cartCount(),
        ], '/' . $slug . '/cart');
    }

    public function update(string $slug): void {
        $key  = $_POST['key'] ?? '';
        $qty  = max(0, (int)($_POST['quantity'] ?? 0));
        $cart = $_SESSION[$this->cartKey];
        if (isset($cart[$key])) {
            if ($qty === 0) unset($cart[$key]);
            else $cart[$key]['quantity'] = $qty;
        }
        $_SESSION[$this->cartKey] = $cart;
        if ($this->isAjax()) {
            $this->json([
                'success'    => true,
                'cart_count' => $this->cartCount(),
                'total'      => number_format($this->cartTotal($_SESSION[$this->cartKey]), 2),
            ]);
        } else {
            $this->redirect('/' . $slug . '/cart');
        }
    }

    public function remove(string $slug): void {
        $key  = $_POST['key'] ?? $_GET['key'] ?? '';
        $cart = $_SESSION[$this->cartKey];
        unset($cart[$key]);
        $_SESSION[$this->cartKey] = $cart;
        if ($this->isAjax()) {
            $this->json([
                'success'    => true,
                'cart_count' => $this->cartCount(),
                'total'      => number_format($this->cartTotal($_SESSION[$this->cartKey]), 2),
            ]);
        } else {
            $this->redirect('/' . $slug . '/cart');
        }
    }

    public function count(string $slug): void {
        $this->json(['count' => $this->cartCount()]);
    }

    private function cartTotal(array $cart): float {
        return (float)array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
    }

    private function cartCount(): int {
        return (int)array_sum(array_column($_SESSION[$this->cartKey] ?? [], 'quantity'));
    }

    private function isAjax(): bool {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }

    private function jsonOrRedirect(array $data, string $fallback): void {
        if ($this->isAjax()) {
            $this->json($data);
        } else {
            $this->setFlash($data['success'] ? 'success' : 'error', $data['message']);
            $this->redirect($fallback);
        }
    }
}