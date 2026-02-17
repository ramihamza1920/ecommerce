<?php

// controlleur pour verifier les commandes


require_once BASE_PATH . 'models/Order.php';
require_once BASE_PATH . 'models/Cart.php';
require_once BASE_PATH . 'models/Product.php';

class OrderController {
    private $order;
    private $cart;
    private $product;

    public function __construct() {
        $this->order = new Order();
        $this->cart = new Cart();
        $this->product = new Product();
    }

    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cartItems = $this->cart->getItems();
            $total = 0;
            foreach ($cartItems as $productId => $quantity) {
                $product = $this->product->getById($productId);
                if ($product) {
                    $total += $product['price'] * $quantity;
                }
            }
            $data = [
                'user_id' => $_SESSION['user_id'], // Associer la commande à l'utilisateur connecté
                'total' => $total
            ];
            if ($this->order->create($data)) {
                $this->cart->clear();
                header('Location: /ecommerce/public/products');
            }
        }
        require_once BASE_PATH . 'views/cart/checkout.php';
    }
}
?>