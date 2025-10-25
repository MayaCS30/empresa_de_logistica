<?php
class DriversController extends Controller {
    public function index() {
        $items = Driver::all();
        $this->view('drivers/index', ['items'=>$items, 'title'=>'Drivers']);
    }
    public function create() {
        $this->view('drivers/create', ['csrf'=>$this->csrf(), 'title'=>'New Driver']);
    }
    public function store() {
        $this->checkCsrf();
        $data = [
            'name'            => trim($_POST['name'] ?? ''),
            'license_number'  => trim($_POST['license'] ?? $_POST['license_number'] ?? ''),
            'phone'           => trim($_POST['phone'] ?? '')
        ];
        if (!$data['name'] || !$data['license_number']) {
            return $this->view('drivers/create', ['csrf'=>$this->csrf(), 'error'=>'Name and License are required', 'title'=>'New Driver']);
        }
        Driver::create($data);
        $this->redirect('/drivers');
    }
    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $item = Driver::find($id);
        if (!$item) { http_response_code(404); exit('Driver not found'); }
        $this->view('drivers/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'title'=>'Edit Driver']);
    }
    public function update() {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'name'            => trim($_POST['name'] ?? ''),
            'license_number'  => trim($_POST['license'] ?? $_POST['license_number'] ?? ''),
            'phone'           => trim($_POST['phone'] ?? '')
        ];
        if (!$data['name'] || !$data['license_number']) {
            $item = array_merge(['id'=>$id], $data);
            return $this->view('drivers/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'error'=>'Name and License are required', 'title'=>'Edit Driver']);
        }
        Driver::update($id, $data);
        $this->redirect('/drivers');
    }
    public function delete() {
        $id = (int)($_POST['id'] ?? 0);
        Driver::delete($id);
        $this->redirect('/drivers');
    }
}
