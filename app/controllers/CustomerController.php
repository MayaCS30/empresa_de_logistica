<?php
class CustomerController extends Controller {
    public function index() {
        $items = Customer::all();
        $this->view('customers/index', ['items'=>$items, 'title'=>'Customers']);
    }
    public function create() {
        $this->view('customers/create', ['csrf'=>$this->csrf(), 'title'=>'New Customer']);
    }
    public function store() {
        $this->checkCsrf();
        $data = [
            'name'  => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? '')
        ];
        if (!$data['name']) {
            return $this->view('customers/create', ['csrf'=>$this->csrf(), 'error'=>'Name is required', 'title'=>'New Customer']);
        }
        Customer::create($data);
        $this->redirect('/customers');
    }
    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $item = Customer::find($id);
        if (!$item) { http_response_code(404); exit('Customer not found'); }
        $this->view('customers/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'title'=>'Edit Customer']);
    }
    public function update() {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'name'  => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? '')
        ];
        if (!$data['name']) {
            $item = array_merge(['id'=>$id], $data);
            return $this->view('customers/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'error'=>'Name is required', 'title'=>'Edit Customer']);
        }
        Customer::update($id, $data);
        $this->redirect('/customers');
    }
    public function delete() {
        $id = (int)($_POST['id'] ?? 0);
        Customer::delete($id);
        $this->redirect('/customers');
    }
}
