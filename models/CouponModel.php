<?php
class CouponModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM coupons ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM coupons WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO coupons (code, discount_percent, valid_until) VALUES (:code, :discount, :valid_until)");
        $stmt->execute([
            ':code' => $data['code'],
            ':discount' => $data['discount_percent'],
            ':valid_until' => $data['valid_until']
        ]);
        return $this->getById($this->pdo->lastInsertId());
    }

    public function update($id, $data)
    {
        $fields = [];
        $params = [':id' => $id];
        foreach (['code', 'discount_percent', 'valid_until'] as $f) {
            if (isset($data[$f])) {
                $fields[] = "$f = :$f";
                $params[":$f"] = $data[$f];
            }
        }
        if (empty($fields)) return false;
        $sql = "UPDATE coupons SET " . implode(", ", $fields) . " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $this->getById($id);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM coupons WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
