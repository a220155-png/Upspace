<?php

class AuthController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("staffmodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        if (isset($_SESSION['staff_num'])) {
            header("Location: " . BASE_URL);
            exit;
        }

        $this->view("login");
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $staff_num = $_POST['staff_num'] ?? '';
        $staff_password = $_POST['staff_password'] ?? '';

        if (
            !is_string($staff_num) ||
            !is_string($staff_password) ||
            trim($staff_num) === '' ||
            $staff_password === ''
        ) {

            $this->view("login", [
                "error" => "Please enter your Staff ID and password."
            ]);
            return;
        }

        // Verify Cloudflare CAPTCHA
        if (!$this->verifyCaptcha()) {
            $this->view("login", [
                "error" => "CAPTCHA verification failed. Please try again."
            ]);
            return;
        }

        $staff = $this->model->readById(trim($staff_num));

        if (
            $staff &&
            !empty($staff['fld_staff_password']) &&
            hash_equals(
                $staff['fld_staff_password'],
                md5($staff_password)
            )
        ) {

            session_regenerate_id(true);

            $_SESSION['staff_num'] = $staff['fld_staff_num'];
            $_SESSION['staff_name'] = $staff['fld_staff_name'];
            $_SESSION['staff_email'] = $staff['fld_staff_email'];
            $_SESSION['staff_role'] = $staff['fld_staff_role'];

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header("Location: " . BASE_URL);
            exit;

        } else {
            $this->view("login", [
                "error" => "Invalid Staff ID or password."
            ]);
        }
    }

        public function logout(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !isset($_SESSION['csrf_token']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals(
                $_SESSION['csrf_token'],
                $_POST['csrf_token']
            )) {

            http_response_code(403);
            exit('Invalid logout request.');
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 3600,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header("Location: " . BASE_URL . "authcontroller");
        exit;
    }

    

        private function verifyCaptcha()
    {
        $token = $_POST['cf-turnstile-response'] ?? '';
        $secret = TURNSTILE_SECRET_KEY;

        if (!is_string($token) || $token === '' || !$secret) {
            return false;
        }

        $url = "https://challenges.cloudflare.com/turnstile/v0/siteverify";

        $data = [
            'secret' => $secret,
            'response' => $token
        ];

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        curl_close($ch);

        if ($response === false) {
            return false;
        }

        $result = json_decode($response, true);

        return ($result['success'] ?? false) === true;
    }
}
