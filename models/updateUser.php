<?php
header('Content-Type: application/json; charset=utf-8');
require "conexion.php";

try {
    $cedula   = $_POST['est_cedula'] ?? null;
    $nombre   = $_POST['est_nombre'] ?? null;
    $apellido = $_POST['est_apellido'] ?? null;
    $direccion= $_POST['est_direccion'] ?? null;
    $telefono = $_POST['est_telefono'] ?? null;
    $genero   = $_POST['est_genero'] ?? null;

    $sql = "UPDATE estudiante SET 
            est_cedula = ?, 
            est_nombre = ?,
            est_apellido = ?,
            est_direccion = ?,
            est_telefono = ?,
            est_genero = ?
        WHERE est_cedula = ?";

    $stmt = $conexion->prepare($sql);   
    $stmt->bind_param("sssssss", 
        $cedula, 
        $nombre, 
        $apellido, 
        $direccion, 
        $telefono, 
        $genero, 
        $cedula
    );

    if (!$stmt->execute()) {
        throw new Exception("Error al actualizar: ".$stmt->error);
    }

    echo json_encode([
        "success" => true,
        "message" => "Estudiante actualizado correctamente"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "errorMsg" => $e->getMessage()
    ]);
}
