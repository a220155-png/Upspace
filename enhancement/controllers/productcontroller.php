<?php

class ProductController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success')
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    private function uploadImage()
    {
        // Check whether an image was selected
        if (
            !isset($_FILES['product_image']) ||
            $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['product_image'];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        // Maximum file size: 5MB
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Image must not exceed 5MB.');
        }

        // Validate actual file type
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (
            !isset($allowedTypes[$mimeType]) ||
            @getimagesize($file['tmp_name']) === false
        ) {
            throw new RuntimeException(
                'Invalid file. Please upload an image only.'
            );
        }

        // Generate a unique filename
        $extension = $allowedTypes[$mimeType];
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        // Define destination
        $uploadDir = __DIR__ . '/../images/';

        // Move uploaded image
        if (
            !move_uploaded_file(
                $file['tmp_name'],
                $uploadDir . $fileName
            )
        ) {
            throw new RuntimeException('Failed to save image.');
        }

        return $fileName;
    }

    public function index()
    {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", ["products" => $records, "flash" => $flash]);
    }

    public function save()
    {
        $data = $_POST;
        $image = null;

        try {
            $image = $this->uploadImage();

            $data['product_image'] = $image ?? '';

            if (!$this->model->create($data)) {
                throw new RuntimeException(
                    'Failed to create product.'
                );
            }

            $this->flash(
                'Product created successfully.',
                'success'
            );

        } catch (PDOException $e) {

            if ($image !== null) {
                @unlink(__DIR__ . '/../images/' . $image);
            }

            $this->flash(
                'Database error: ' . $e->getCode() .
                    ' | Driver code: ' . ($e->errorInfo[1] ?? 'Unknown'),
                'danger'
            );
        } catch (RuntimeException $e) {

            if ($image !== null) {
                @unlink(__DIR__ . '/../images/' . $image);
            }

            $this->flash($e->getMessage(), 'danger');
        }

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function edit($id)
    {
        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update()
    {
        $data = $_POST;
        $image = null;

        try {
            $product = $this->model->readById(
                $data['original_product_num'] ?? ''
            );

            if (!$product) {
                throw new RuntimeException('Product not found.');
            }

            $image = $this->uploadImage();

            if ($image !== null) {
                $data['product_image'] = $image;
            } else {
                $data['product_image'] =
                    $product['fld_product_image'] ?? '';
            }

            if (!$this->model->update($data)) {
                throw new RuntimeException(
                    'Failed to update product.'
                );
            }

            $this->flash(
                'Product updated successfully.',
                'success'
            );

        } catch (PDOException $e) {

            if ($image !== null) {
                @unlink(__DIR__ . '/../images/' . $image);
            }

            $message = $e->errorInfo[2] ?? '';

            if (preg_match("/column '([a-zA-Z0-9_]+)'/i", $message, $matches)) {
                $this->flash(
                    'Invalid data for column: ' . $matches[1],
                    'danger'
                );
            } else {
                $this->flash('Database operation failed.', 'danger');
            }
        } catch (RuntimeException $e) {

            if ($image !== null) {
                @unlink(__DIR__ . '/../images/' . $image);
            }

            $this->flash($e->getMessage(), 'danger');
        }

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function delete($id)
    {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}
