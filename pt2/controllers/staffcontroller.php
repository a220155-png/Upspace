<?php

class staffController extends Controller {
    private $model;

    public function __construct(){
        $this -> model = $this->model("staffmodel");
    }

    public function index(){
        $records = $this->model->readAll();
        $this->view("staffs",["astaffs" => $records]);
    }

    public function save(){
        $data = $_POST;
        $this->model->create($data);

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);

        if(!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "astaffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);
        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }
}

?>