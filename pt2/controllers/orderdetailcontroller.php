<?php
 
class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;
 
    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) session_start();
    }
 
    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }
 
        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }
        $_SESSION['current_order_num'] = $orderNum;
        $this->view("orderdetails", [
            "order"    => $order,
            "orderDetails"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }
 
    public function save() {

 
        $data = $_POST;
        $this->detailModel->create($data);
 
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_POST['current_order_num']);
        exit();
    }
 
    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $_SESSION['current_order_num'] = $detail['fld_order_num'];
 
        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "orderDetails"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }
 
    public function update() {
 
        $data = $_POST;
        $this->detailModel->update($data);
 
        $this->index($_SESSION['current_order_num']);
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_POST['current_order_num']);
        exit();
    }
 
    public function delete($id) {
 
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $_SESSION['current_order_num'] = $detail['fld_order_num'];
        $this->detailModel->delete($id);
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $detail['fld_order_num']);
        exit;
    }

    
}
 
?> 