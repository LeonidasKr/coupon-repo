<?php
class Auth
{
    private $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function checkApiKey($apiKeyPlain)
    {
        if (!$apiKeyPlain) return false;
        $stmt = $this->pdo->prepare("SELECT api_key_hash, is_active FROM api_keys WHERE is_active = 1");
        $stmt->execute();
        while ($row = $stmt->fetch()) {
            if (password_verify($apiKeyPlain, $row['api_key_hash'])) {
                return true;
            }
        }
        return false;
    }
}
