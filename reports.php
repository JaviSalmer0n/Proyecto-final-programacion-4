<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

/* Crear un reporte con los campos de dirección incluidos */
function crear_reporte(PDO $pdo, int $ciudadano_id, int $tipo_servicio_id, string $descripcion, array $direccion = []): int {
    $calle = $direccion['calle'] ?? null;
    $numero = $direccion['numero'] ?? null;
    $colonia = $direccion['colonia'] ?? null;
    $municipio = $direccion['municipio'] ?? null;
    $estado = $direccion['estado'] ?? null;
    $codigo_postal = $direccion['codigo_postal'] ?? null;

    $sql = "INSERT INTO Reportes (ciudadano_id, tipo_servicio_id, descripcion, calle, numero, colonia, municipio, estado, codigo_postal, fecha_reporte)
            VALUES (:ciudadano_id, :tipo_servicio_id, :descripcion, :calle, :numero, :colonia, :municipio, :estado, :codigo_postal, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':ciudadano_id' => $ciudadano_id,
        ':tipo_servicio_id' => $tipo_servicio_id,
        ':descripcion' => $descripcion,
        ':calle' => $calle,
        ':numero' => $numero,
        ':colonia' => $colonia,
        ':municipio' => $municipio,
        ':estado' => $estado,
        ':codigo_postal' => $codigo_postal
    ]);
    return (int)$pdo->lastInsertId();
}

/* Obtener reportes del usuario (solo sus reportes) */
function obtener_reportes_usuario(PDO $pdo, int $ciudadano_id): array {
    $sql = "SELECT 
                r.reporte_id,
                ts.nombre AS tipo_servicio,
                r.descripcion,
                r.calle, r.numero, r.colonia, r.municipio, r.estado AS direccion_estado, r.codigo_postal,
                r.estado_direccion,
                r.fecha_reporte,
                a.asignacion_id,
                d.nombre AS dependencia,
                a.encargado
            FROM Reportes r
            LEFT JOIN Tipos_Servicio ts ON r.tipo_servicio_id = ts.tipo_servicio_id
            LEFT JOIN Asignaciones a ON r.reporte_id = a.reporte_id
            LEFT JOIN Dependencias d ON a.dependencia_id = d.dependencia_id
            WHERE r.ciudadano_id = :cid
            ORDER BY r.fecha_reporte DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $ciudadano_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}