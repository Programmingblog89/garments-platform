<?php
// controllers/Brand/CheckoutController.php
namespace Controllers\Brand;

use Models\Order;

class CheckoutController extends BrandController {

    private Order $orderModel;

    public function __construct() {
        parent::__construct();
        $this->orderModel = new Order();
    }

    public function index(string $slug): void {
        $this->requireLogin();
        $cart = $_SESSION['cart_' . TENANT_ID] ?? [];
        if (empty($cart)) { $this->redirect('/' . $slug . '/cart'); return; }

        $total = (float)array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        $db   = \Core\DatabaseManager::getBrandConnection();
        $stmt = $db->prepare("SELECT * FROM customer_addresses WHERE customer_id = ? ORDER BY is_default DESC");
        $stmt->execute([$_SESSION['customer_id_' . TENANT_ID]]);
        $addresses = $stmt->fetchAll();

        $this->brandView('checkout.index', [
            'title'     => 'Checkout',
            'cart'      => $cart,
            'total'     => $total,
            'addresses' => $addresses,
        ]);
    }

    public function placeOrder(string $slug): void {
        $this->requireLogin();
        if (!$this->isPost()) { $this->redirect('/' . $slug . '/checkout'); return; }
        $this->validateCsrf();

        $cart = $_SESSION['cart_' . TENANT_ID] ?? [];
        if (empty($cart)) { $this->redirect('/' . $slug . '/cart'); return; }

        $errors = $this->validateShipping($_POST);
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/' . $slug . '/checkout');
        }

        $subtotal = (float)array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        $orderId = $this->orderModel->create([
            'customer_id'      => $_SESSION['customer_id_' . TENANT_ID],
            'order_number'     => $this->orderModel->generateOrderNumber(),
            'status'           => 'pending',
            'payment_status'   => 'pending',
            'payment_method'   => trim($_POST['payment_method'] ?? 'cod'),
            'subtotal'         => $subtotal,
            'shipping_amount'  => 0.00,
            'tax_amount'       => 0.00,
            'total'            => $subtotal,
            'shipping_name'    => trim($_POST['shipping_name']    ?? ''),
            'shipping_phone'   => trim($_POST['shipping_phone']   ?? ''),
            'shipping_address' => trim($_POST['shipping_address'] ?? ''),
            'shipping_city'    => trim($_POST['shipping_city']    ?? ''),
            'shipping_state'   => trim($_POST['shipping_state']   ?? ''),
            'shipping_pincode' => trim($_POST['shipping_pincode'] ?? ''),
            'customer_note'    => trim($_POST['customer_note']    ?? ''),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        if (!$orderId) {
            $this->setFlash('error', 'Failed to place order. Please try again.');
            $this->redirect('/' . $slug . '/checkout');
        }

        $db = \Core\DatabaseManager::getBrandConnection();
        foreach ($cart as $item) {
            $db->prepare(
                "INSERT INTO order_items
                 (order_id, product_id, variant_id, product_name, variant_info, price, quantity, total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            )->execute([
                $orderId,
                $item['product_id'],
                $item['variant_id'],
                $item['name'],
                $item['variant_info'],
                $item['price'],
                $item['quantity'],
                $item['price'] * $item['quantity'],
            ]);
        }

        $_SESSION['cart_' . TENANT_ID] = [];
        $this->redirect('/' . $slug . '/orders/' . $orderId . '/confirmation');
    }

    public function confirmation(string $slug, string $orderId): void {
        $this->requireLogin();
        $order = $this->orderModel->getWithItems((int)$orderId);
        if (!$order || $order['customer_id'] != $_SESSION['customer_id_' . TENANT_ID]) {
            $this->redirect('/' . $slug);
        }
        $this->brandView('checkout.confirmation', [
            'title' => 'Order Confirmed — ' . $order['order_number'],
            'order' => $order,
        ]);
    }

    private function validateShipping(array $post): array {
        $errors = [];
        if (empty(trim($post['shipping_name']    ?? ''))) $errors[] = 'Full name is required.';
        if (empty(trim($post['shipping_phone']   ?? ''))) $errors[] = 'Phone is required.';
        if (empty(trim($post['shipping_address'] ?? ''))) $errors[] = 'Address is required.';
        if (empty(trim($post['shipping_city']    ?? ''))) $errors[] = 'City is required.';
        if (empty(trim($post['shipping_state']   ?? ''))) $errors[] = 'State is required.';
        if (!preg_match('/^\d{6}$/', trim($post['shipping_pincode'] ?? '')))
            $errors[] = 'Valid 6-digit pincode required.';
        return $errors;
    }
}