<?php
require_once __DIR__ . '/../models/CouponModel.php';

class CouponController
{
    private $model;

    public function __construct(CouponModel $model)
    {
        $this->model = $model;
    }

    private function validate($data, &$errors, $isUpdate = false)
    {
        $errors = [];
        if (!$isUpdate || isset($data['code'])) {
            if (empty($data['code'])) $errors[] = 'code is required';
        }
        if (!$isUpdate || isset($data['discount_percent'])) {
            $dp = $data['discount_percent'] ?? -1;
            if (!is_numeric($dp) || $dp < 0 || $dp > 100) $errors[] = 'discount_percent must be between 0 and 100';
        }
        if (!$isUpdate || isset($data['valid_until'])) {
            $d = DateTime::createFromFormat('Y-m-d', $data['valid_until'] ?? '');
            if (!$d) $errors[] = 'valid_until must be in YYYY-MM-DD format';
        }
        return empty($errors);
    }

    public function handle($method, $id, $input)
    {
        switch ($method) {
            case 'GET':
                if ($id === null) return $this->model->getAll();
                $coupon = $this->model->getById($id);
                if (!$coupon) throw new Exception('Not Found', 404);
                return $coupon;

            case 'POST':
                $errors = [];
                if (!$this->validate($input, $errors)) throw new Exception(json_encode($errors), 400);
                return $this->model->create($input);

            case 'PUT':
                if ($id === null) throw new Exception('ID required', 400);
                $errors = [];
                if (!$this->validate($input, $errors, true)) throw new Exception(json_encode($errors), 400);
                $updated = $this->model->update($id, $input);
                if (!$updated) throw new Exception('Not Found', 404);
                return $updated;

            case 'DELETE':
                if ($id === null) throw new Exception('ID required', 400);
                if (!$this->model->delete($id)) throw new Exception('Not Found', 404);
                return ['message' => 'Deleted'];

            default:
                throw new Exception('Method Not Allowed', 405);
        }
    }
}
