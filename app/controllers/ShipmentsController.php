<?php
class ShipmentsController extends Controller {
    private function lists(): array {
        return [
            'customers' => Customer::options(),
            'drivers'   => Driver::options(),
            'vehicles'  => Vehicle::options(),
            'packages'  => Package::options(),
        ];
    }

    public function index() {
        $items = Shipment::allWithJoins();
        $this->view('shipments/index', ['items'=>$items, 'title'=>'Shipments']);
    }

    public function create() {
        $data = $this->lists();
        $data['csrf'] = $this->csrf();
        $data['title'] = 'New Shipment';
        $this->view('shipments/create', $data);
    }

    public function store() {
        $this->checkCsrf();
        $data = [
            'customer_id'   => (int)($_POST['customer_id'] ?? 0),
            'driver_id'     => (int)($_POST['driver_id'] ?? 0),
            'vehicle_id'    => (int)($_POST['vehicle_id'] ?? 0),
            'package_id'    => (int)($_POST['package_id'] ?? 0),
            'ship_date'     => $_POST['ship_date'] ?? null,
            'delivery_date' => $_POST['delivery_date'] ?? null,
            'status'        => $_POST['status'] ?? 'pending',
            'notes'         => trim($_POST['notes'] ?? ''),
        ];
        if (!$data['customer_id'] || !$data['driver_id'] || !$data['vehicle_id'] || !$data['package_id']) {
            $dataLists = $this->lists();
            $dataLists['csrf']  = $this->csrf();
            $dataLists['error'] = 'All selectors are required';
            $dataLists['title'] = 'New Shipment';
            return $this->view('shipments/create', $dataLists);
        }
        Shipment::create($data);
        $this->redirect('/shipments');
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $item = Shipment::find($id);
        if (!$item) { http_response_code(404); exit('Shipment not found'); }
        $data = $this->lists();
        $data['item'] = $item;
        $data['csrf'] = $this->csrf();
        $data['title'] = 'Edit Shipment';
        $this->view('shipments/edit', $data);
    }

    public function update() {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'customer_id'   => (int)($_POST['customer_id'] ?? 0),
            'driver_id'     => (int)($_POST['driver_id'] ?? 0),
            'vehicle_id'    => (int)($_POST['vehicle_id'] ?? 0),
            'package_id'    => (int)($_POST['package_id'] ?? 0),
            'ship_date'     => $_POST['ship_date'] ?? null,
            'delivery_date' => $_POST['delivery_date'] ?? null,
            'status'        => $_POST['status'] ?? 'pending',
            'notes'         => trim($_POST['notes'] ?? ''),
        ];
        if (!$data['customer_id'] || !$data['driver_id'] || !$data['vehicle_id'] || !$data['package_id']) {
            $dataLists = $this->lists();
            $dataLists['item'] = array_merge(['id'=>$id], $data);
            $dataLists['csrf'] = $this->csrf();
            $dataLists['error'] = 'All selectors are required';
            $dataLists['title'] = 'Edit Shipment';
            return $this->view('shipments/edit', $dataLists);
        }
        Shipment::update($id, $data);
        $this->redirect('/shipments');
    }

    public function delete() {
        $id = (int)($_POST['id'] ?? 0);
        Shipment::delete($id);
        $this->redirect('/shipments');
    }
}
