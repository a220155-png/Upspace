<?php

class staffController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("staffmodel");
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

    private function validateStaff($data, $isUpdate = false)
    {
        if (empty(trim($data['staff_num'] ?? ''))) {
            return 'Staff ID is required.';
        }

        if (empty(trim($data['staff_name'] ?? ''))) {
            return 'Staff name is required.';
        }

        if (empty(trim($data['staff_phone'] ?? ''))) {
            return 'Phone number is required.';
        }

        if (
            !filter_var(
                $data['staff_email'] ?? '',
                FILTER_VALIDATE_EMAIL
            )
        ) {
            return 'Invalid email address.';
        }

        if (!$isUpdate && ($data['staff_password'] ?? '') === '') {
            return 'Password is required.';
        }

        if (
            !in_array(
                $data['staff_role'] ?? '',
                ['Admin', 'Normal Staff'],
                true
            )
        ) {
            return 'Invalid staff role.';
        }

        return null;
    }

    public function index()
    {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", ["astaffs" => $records, "flash" => $flash]);
    }

    public function save()
    {
        $data = $_POST;

        $error = $this->validateStaff($data);

        if ($error) {
            $this->flash($error, 'danger');
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        if ($this->model->readById($data['staff_num'])) {
            $this->flash('Staff ID already exists.', 'danger');
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        if ($this->model->create($data)) {
            $this->flash('Staff created successfully.', 'success');
        } else {
            $this->flash('Failed to create staff.', 'danger');
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function edit($id)
    {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        unset($astaff['fld_staff_password']);

        $this->view("staffs", [
            "astaff" => $astaff,
            "astaffs" => $this->model->readAll()
        ]);
    }

    public function update()
    {
        $data = $_POST;

        $error = $this->validateStaff($data, true);

        if ($error) {
            $this->flash($error, 'danger');
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        if (
            empty($data['original_staff_num']) ||
            !$this->model->readById($data['original_staff_num'])
        ) {
            $this->flash('Staff record not found.', 'danger');
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        if ($this->model->update($data)) {
            $this->flash('Staff updated successfully.', 'success');
        } else {
            $this->flash('Failed to update staff.', 'danger');
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function delete($id)
    {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }
}
