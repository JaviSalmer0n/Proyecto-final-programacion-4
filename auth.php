<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';

function encrypt_string(string $plaintext): string {
    $key = hash('sha256', ENC_KEY, true);
    $iv = random_bytes(12);
    $tag = '';
    $cipher = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    if ($cipher === false) {
        throw new RuntimeException('Encrypt failed');
    }
    return base64_encode($iv . $tag . $cipher);
}

function decrypt_string(string $blob): string {
    $key = hash('sha256', ENC_KEY, true);
    $data = base64_decode($blob, true);
    if ($data === false || strlen($data) < 28) return '';
    $iv = substr($data, 0, 12);
    $tag = substr($data, 12, 16);
    $ciphertext = substr($data, 28);
    $plain = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return $plain === false ? '' : $plain;
}

/**
 * Registra un ciudadano asegurando unicidad por email (email_hash).
 * Lanza DomainException si el email ya existe.
 * Retorna el id insertado.
 */
function register_ciudadano(PDO $pdo, string $nombre, string $apellido, string $email, string $telefono, string $password, string $genero = 'Otro'): int {
    $email_norm = mb_strtolower(trim($email));
    $email_hash = hash('sha256', $email_norm);

    // Verificar existencia por email_hash si la columna existe
    $checkSql = "SELECT ciudadano_id FROM Ciudadanos WHERE email_hash = :eh LIMIT 1";
    try {
        $stmt = $pdo->prepare($checkSql);
        $stmt->execute([':eh' => $email_hash]);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($exists) {
            throw new DomainException('El correo ya está registrado.');
        }
    } catch (PDOException $e) {
        // Si la columna email_hash no existe, puedes decidir manejarlo de forma distinta.
        // Para evitar insertar duplicados en ese caso, podríamos buscar por email_cifrado (ineficiente),
        // pero aquí asumimos que ya añadiste email_hash a la tabla.
    }

    $email_enc = encrypt_string($email_norm);
    $telefono_enc = $telefono !== '' ? encrypt_string($telefono) : null;
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO Ciudadanos (nombre, apellido, email_cifrado, telefono_cifrado, contrasena, genero, fecha_registro)
            VALUES (:nombre, :apellido, :email_cifrado, :telefono_cifrado, :contrasena, :genero, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':apellido' => $apellido,
        ':email_cifrado' => $email_enc,
        ':telefono_cifrado' => $telefono_enc,
        ':contrasena' => $pass_hash,
        ':genero' => $genero
    ]);

    $id = (int)$pdo->lastInsertId();

    // Intentamos actualizar la columna email_hash en caso de que exista
    try {
        $pdo->prepare("UPDATE Ciudadanos SET email_hash = :eh WHERE ciudadano_id = :id")
            ->execute([':eh' => $email_hash, ':id' => $id]);
    } catch (Throwable $e) {
        // ignorar si la columna no existe, pero recomendamos tenerla
    }

    return $id;
}

/**
 * Login: buscar por email_hash y verificar contraseña.
 * Retorna array con datos de usuario o false si falla.
 */
function login_ciudadano(PDO $pdo, string $email, string $password): array|false {
    $email_norm = mb_strtolower(trim($email));
    $email_hash = hash('sha256', $email_norm);

    $sql = "SELECT ciudadano_id, nombre, apellido, email_cifrado, contrasena FROM Ciudadanos WHERE email_hash = :eh LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':eh' => $email_hash]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) return false;

    if (!password_verify($password, $row['contrasena'])) {
        return false;
    }

    $email_plain = decrypt_string($row['email_cifrado']);
    return [
        'ciudadano_id' => (int)$row['ciudadano_id'],
        'nombre' => $row['nombre'],
        'apellido' => $row['apellido'],
        'email' => $email_plain
    ];
}