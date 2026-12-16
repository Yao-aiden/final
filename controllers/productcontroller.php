<?php

require_once __DIR__ . '/../core/productimage.php';

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    private function saveProduct($data, $editing) {
        if (empty($data)) {
            http_response_code(413);
            $this->flash('Upload too large. Please choose a smaller image.', 'danger');
            $this->index();
            return false;
        }

        $current = null;
        if ($editing) {
            $current = $this->model->readById($data['original_product_num'] ?? '');
            if (!$current) {
                http_response_code(404);
                exit('Product not found.');
            }
        }

        $previous = $current['fld_product_image'] ?? '';
        $uploaded = null;
        try {
            $uploaded = ProductImage::upload($_FILES['product_image'] ?? null);
            $data['product_image'] = $uploaded ?? $previous;
            if ($editing) {
                $this->model->update($data);
            } else {
                $this->model->create($data);
            }
        } catch (RuntimeException $error) {
            ProductImage::remove($uploaded);
            $message = $error instanceof PDOException
                ? 'Could not save the product. Please check the Product ID.'
                : $error->getMessage();
            $this->view('products', [
                'products' => $this->model->readAll(),
                'aproduct' => $current,
                'submitted' => $data,
                'uploadError' => $message
            ]);
            return false;
        }

        if ($uploaded !== null) {
            ProductImage::remove($previous);
        }
        return true;
    }

    public function save() {
        $data = $_POST;
        if (!$this->saveProduct($data, false)) return;
        $this->flash('Product created successfully.', 'success');
        $this->index();
    }

    public function details($id = '') {
        $product = $this->model->readById($id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found.');
        }
        $this->view('productdetails', ['product' => $product]);
    }

    public function edit($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        if (!$this->saveProduct($data, true)) return;
        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->model->delete($id);
        ProductImage::remove($aproduct['fld_product_image']);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}

?>
