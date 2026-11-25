<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class PasswordReset
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function create(int $userId): ?string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT id
                FROM utilisateurs
                WHERE id = :id
                  AND actif = 1
                FOR UPDATE
            ");

            $stmt->execute(['id' => $userId]);

            if ($stmt->fetchColumn() === false) {
                $this->pdo->rollBack();
                return null;
            }

            $stmt = $this->pdo->prepare("
                SELECT utilisateur_id
                FROM password_resets
                WHERE utilisateur_id = :id
                  AND created_at >
                      DATE_SUB(NOW(), INTERVAL 60 SECOND)
            ");

            $stmt->execute(['id' => $userId]);

            if ($stmt->fetchColumn() !== false) {
                $this->pdo->rollBack();
                return null;
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO password_resets (
                    utilisateur_id,
                    token_hash,
                    expires_at,
                    created_at
                ) VALUES (
                    :user_id,
                    :token_hash,
                    DATE_ADD(NOW(), INTERVAL 30 MINUTE),
                    NOW()
                )
                ON DUPLICATE KEY UPDATE
                    token_hash = VALUES(token_hash),
                    expires_at = VALUES(expires_at),
                    created_at = NOW()
            ");

            $stmt->execute([
                'user_id' => $userId,
                'token_hash' => $tokenHash
            ]);

            $this->pdo->commit();

            return $token;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    private function validFormat(string $token): bool
    {
        return preg_match(
            '/^[a-f0-9]{64}$/D',
            $token
        ) === 1;
    }

    public function isValid(string $token): bool
    {
        if (!$this->validFormat($token)) {
            return false;
        }

        $stmt = $this->pdo->prepare("
            SELECT pr.utilisateur_id
            FROM password_resets pr
            INNER JOIN utilisateurs u
                ON u.id = pr.utilisateur_id
            WHERE pr.token_hash = :token_hash
              AND pr.expires_at > NOW()
              AND u.actif = 1
            LIMIT 1
        ");

        $stmt->execute([
            'token_hash' => hash('sha256', $token)
        ]);

        return $stmt->fetchColumn() !== false;
    }

    public function reset(
        string $token,
        string $password
    ): bool {
        if (!$this->validFormat($token)) {
            return false;
        }

        $tokenHash = hash('sha256', $token);

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT utilisateur_id
                FROM password_resets
                WHERE token_hash = :token_hash
                  AND expires_at > NOW()
            ");

            $stmt->execute([
                'token_hash' => $tokenHash
            ]);

            $userId = $stmt->fetchColumn();

            if ($userId === false) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                SELECT id
                FROM utilisateurs
                WHERE id = :id
                  AND actif = 1
                FOR UPDATE
            ");

            $stmt->execute(['id' => $userId]);

            if ($stmt->fetchColumn() === false) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                DELETE FROM password_resets
                WHERE utilisateur_id = :id
                  AND token_hash = :token_hash
                  AND expires_at > NOW()
            ");

            $stmt->execute([
                'id' => $userId,
                'token_hash' => $tokenHash
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                UPDATE utilisateurs
                SET mot_de_passe = :password
                WHERE id = :id
            ");

            $stmt->execute([
                'password' => $passwordHash,
                'id' => $userId
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}