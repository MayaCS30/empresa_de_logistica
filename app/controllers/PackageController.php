<?php
class PackageController extends Controller {
    public function index() {
        $items = Package::all();
        $this->view('packages/index', ['items'=>$items, 'title'=>'Packages']);
    }
    public function create() {
        $this->view('packages/create', ['csrf'=>$this->csrf(), 'title'=>'New Package']);
    }
    public function store() {
        $this->checkCsrf();
        $data = [
            'code'        => trim($_POST['code'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'weight_kg'   => ($_POST['weight_kg'] ?? '') !== '' ? (float)$_POST['weight_kg'] : null,
            'dimensions'  => trim($_POST['dimensions'] ?? ''),
        ];
        if (!$data['code']) {
            return $this->view('packages/create', ['csrf'=>$this->csrf(), 'error'=>'Code is required', 'title'=>'New Package']);
        }
        Package::create($data);
        $this->redirect('/packages');
    }
    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $item = Package::find($id);
        if (!$item) { http_response_code(404); exit('Package not found'); }
        $this->view('packages/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'title'=>'Edit Package']);
    }
    public function update() {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'code'        => trim($_POST['code'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'weight_kg'   => ($_POST['weight_kg'] ?? '') !== '' ? (float)$_POST['weight_kg'] : null,
            'dimensions'  => trim($_POST['dimensions'] ?? ''),
        ];
        if (!$data['code']) {
            $item = array_merge(['id'=>$id], $data);
            return $this->view('packages/edit', ['item'=>$item, 'csrf'=>$this->csrf(), 'error'=>'Code is required', 'title'=>'Edit Package']);
        }
        Package::update($id, $data);
        $this->redirect('/packages');
    }
    public function delete() {
        $id = (int)($_POST['id'] ?? 0);
        Package::delete($id);
        $this->redirect('/packages');
    }
}
