<?php

// controlleur pour verifier les card   


require_once BASE_PATH . 'models/Cart.php';
require_once BASE_PATH . 'models/Product.php';

class CartController {
    private $cart;
    private $product;

    public function __construct() {
        $this->cart = new Cart();
        $this->product = new Product();
    }

    public function index() {
        $cartItems = $this->cart->getItems();
        $products = [];
        foreach ($cartItems as $productId => $quantity) {
            $product = $this->product->getById($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity
                ];
            }
        }
        require_once BASE_PATH . 'views/cart/index.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'];
            $quantity = $_POST['quantity'] ?? 1;
            $this->cart->add($productId, $quantity);
            header('Location: /ecommerce/public/cart');
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $POST['product_id'];
            $quantity = $_POST['quantity'];
            $this->cart->update($productId, $quantity);
            header('Location: /ecommerce/public/cart');
        }
    }

    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'];
            $this->cart->remove($productId);
            header('Location: /ecommerce/public/cart');
        }
    }
}
?>