<?php
class VehiclesController extends Controller {
    public function index() {
        $items = Vehicle::all();
        $this->view('vehicles/index', ['items'=>$items, 'title'=>'Vehicles']);
    }
    public function create() {
        $this->view('vehicles/create', ['csrf'=>$this->csrf(), 'title'=>'New Vehicle']);
    }
    public function store() {
        $this->checkCsrf();
        $data = [
            'plate' => trim($_POST['plate'] ?? ''),
            'brand' => trim($_POST['brand'] ?? ''),
            'model' => trim($_POST['model'] ?? ''),
            'year'  => ($_POST['year'] ?? '') !== '' ? (int)$_POST['year'] : null,
        ];
        if (!$data['plate']) {
            return $this->view('vehicles/create', ['csrf'=>$this->csrf(), 'error'=>'Plate is required', 'title'=>'New Vehicle']);
        }
        Vehicle::create($data);
        $this->redirect('/vehicles');
    }
    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $item = Vehicle::find($id);
        if (!$item) { http_response_code(404); exit('Vehicle not found'); }
        $this->view('vehicles/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'title'=>'Edit Vehicle']);
    }
    public function update() {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'plate' => trim($_POST['plate'] ?? ''),
            'brand' => trim($_POST['brand'] ?? ''),
            'model' => trim($_POST['model'] ?? ''),
            'year'  => ($_POST['year'] ?? '') !== '' ? (int)$_POST['year'] : null,
        ];
        if (!$data['plate']) {
            $item = array_merge(['id'=>$id], $data);
            return $this->view('vehicles/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'error'=>'Plate is required', 'title'=>'Edit Vehicle']);
        }
        Vehicle::update($id, $data);
        $this->redirect('/vehicles');
    }
    public function delete() {
        $id = (int)($_POST['id'] ?? 0);
        Vehicle::delete($id);
        $this->redirect('/vehicles');
    }
}
