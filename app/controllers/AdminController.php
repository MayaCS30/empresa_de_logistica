<?php
class AdminController extends Controller {
    private function requireAuth() {
        if (empty($_SESSION['user'])) { $this->redirect('/login'); }
    }
    public function dashboard() {
        $this->requireAuth();
        $this->view('admin/dashboard', ['title'=>'Dashboard']);
    }
}
