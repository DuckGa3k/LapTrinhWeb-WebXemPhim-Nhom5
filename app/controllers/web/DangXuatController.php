<?php

class DangXuatController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        unset($_SESSION['user_login']);
        unset($_SESSION['admin_id']);

        // Nếu muốn dọn sạch hoàn toàn session
        session_destroy();

        header("Location: " . _WEB_ROOT . "/trangchu");
        exit;
    }
}
