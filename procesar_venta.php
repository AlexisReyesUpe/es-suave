<?php
// procesar_venta.php
header('Content-Type: application/json');
include 'Config/db.php'; 

// Leer el JSON enviado por JavaScript
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || empty($data['productos'])) {
    echo json_encode(['success' => false, 'message' => 'El carrito se encuentra vacío.']);
    exit;
}

try {
    // Iniciamos una transacción SQL para asegurar consistencia atómica completa
    $pdo->beginTransaction();

    foreach ($data['productos'] as $item) {
        $id = intval($item['id']);
        $cantidad = intval($item['cantidad']);

        // 1. Validar stock real actual directamente en base de datos
        $stmt = $pdo->prepare("SELECT stock, nombre FROM productos WHERE id = :id FOR UPDATE");
        $stmt->execute(['id' => $id]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            throw new Exception("El producto seleccionado no existe.");
        }

        if ($producto['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para: " . $producto['nombre']);
        }

        // 2. Decrementar el Stock físico en la tabla correspondiente
        $updateStmt = $pdo->prepare("UPDATE productos SET stock = stock - :cantidad WHERE id = :id");
        $updateStmt->execute([
            'cantidad' => $cantidad,
            'id' => $id
        ]);
    }

    // Si todo sale bien, consolidamos los cambios
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => '¡Venta simulada y registrada con éxito! El inventario ha sido actualizado.']);

} catch (Exception $e) {
    // Si algo falla, revertimos para evitar corrupción de datos
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>