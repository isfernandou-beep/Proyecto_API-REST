<?php
namespace App;

use PDO;

class ProductController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): void {
        $stmt = $this->db->query("SELECT * FROM productos ORDER BY id");
        $productos = $stmt->fetchAll();
        echo json_encode([
            'success' => true,
            'data' => $productos
        ]);
    }

    public function create(array $data): void {
        if (empty($data['codigo']) || empty($data['producto']) 
            || !isset($data['precio']) || !isset($data['cantidad'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Campos obligatorios: codigo, producto, precio, cantidad']);
            return;
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO productos (codigo, producto, precio, cantidad) 
                 VALUES (:codigo, :producto, :precio, :cantidad)"
            );
            $stmt->execute([
                ':codigo'   => $data['codigo'],
                ':producto' => $data['producto'],
                ':precio'   => $data['precio'],
                ':cantidad' => $data['cantidad'],
            ]);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Producto creado',
                'id' => $this->db->lastInsertId()
            ]);
        } catch (\PDOException $e) {
            http_response_code(409);
            echo json_encode(['error' => 'El código ya existe']);
        }
    }

    public function update(int $id, array $data): void {
        if (empty($data['producto']) || !isset($data['precio']) || !isset($data['cantidad'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Campos obligatorios: producto, precio, cantidad']);
            return;
        }

        $stmt = $this->db->prepare(
            "UPDATE productos SET producto = :producto, precio = :precio, 
             cantidad = :cantidad WHERE id = :id"
        );
        $stmt->execute([
            ':producto' => $data['producto'],
            ':precio'   => $data['precio'],
            ':cantidad' => $data['cantidad'],
            ':id'       => $id,
        ]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado']);
            return;
        }

        echo json_encode(['success' => true, 'message' => 'Producto actualizado']);
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado']);
            return;
        }

        echo json_encode(['success' => true, 'message' => 'Producto eliminado']);
    }
}