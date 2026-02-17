<?php


// contrlloeur pour verifier les produit   



require_once BASE_PATH . 'models/Product.php';

class ProductController {
    private $product;

    public function __construct() {
        $this->product = new Product();
    }

    public function index() {
        $products = $this->product->getAll();
        require_once BASE_PATH . 'views/products/index.php';
    }

    public function show($id) {
        $product = $this->product->getById($id);
        if ($product) {
            require_once BASE_PATH . 'views/products/show.php';
        } else {
            http_response_code(404);
            require_once BASE_PATH . 'views/404.php';
        }
    }

    public function adminIndex() {
        $products = $this->product->getAll();
        require_once BASE_PATH . 'views/admin/products/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'image' => $_FILES['image']['name'] ?? 'placeholder.jpg'
            ];
            if (!empty($_FILES['image']['name'])) {
                move_uploaded_file($_FILES['image']['tmp_name'], BASE_PATH . 'public/images/' . $data['image']);
            }
            if ($this->product->create($data)) {
                header('Location: /ecommerce/public/admin/products');
            }
        }
        require_once BASE_PATH . 'views/admin/products/create.php';
    }

    public function edit($id) {
        $product = $this->product->getById($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'image' => $_FILES['image']['name'] ?? $product['image']
            ];
            if (!empty($_FILES['image']['name'])) {
                move_uploaded_file($_FILES['image']['tmp_name'], BASE_PATH . 'public/images/' . $data['image']);
            }
            if ($this->product->update($id, $data)) {
                header('Location: /ecommerce/public/admin/products');
            }
        }
        require_once BASE_PATH . 'views/admin/products/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            if ($this->product->delete($id)) {
                header('Location: /ecommerce/public/admin/products');
            }
        }
    }
}
?>