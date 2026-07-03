<?php

require_once __DIR__ . '/application.php';
require_once __DIR__ . '/../entities/Valoracion.php'; 
require_once __DIR__ . '/util.php';

class ValoracionDAO {

    public static function crearValoracionDesdeFila($row) {

         return new Valoracion(
            $row['id'],
            $row['prodcuto_id'],
            $row['usuario_id'],
            $row['valoracion'],
            $row['comentario'],
            $row['utilidad'],
            $row['username'] ?? '',
            $row['nombre']?? '',
            $row['apellidos'?? '']
        );
    }

    public static function getByProducto ($producto_id){
        global $conn;

        $stmt = $conn->prepare("SELECT v.* u.username, u.nombre, u.apellidos FROM valoraciones v JOIN usuarios u ON  v.usuario_id = u.id WHERE v.producto_id = ? ORDER BY v.utilidad DESC, v.id ASC
        ");
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $valoraciones = [];
        while ($row = $result-> fetch_assoc()){
            $valoraciones[] = self::crearValoracionDesdeFila($row);
        }

        $result->free();
        $stmt->close();
        return $valoraciones;
    }
    
    public static function getByProductoUsuario ($producto_id, $usuario_id){
        global $conn;

        $stmt = $conn->prepare("SELECT v.* u.username, u.nombre, u.apellidos FROM valoraciones v JOIN usuarios u ON  v.usuario_id = u.id WHERE v.producto_id = ? AND v.usuario_id = ? LIMIT 1
        ");
        $stmt->bind_param("ii", $producto_id, $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result-> fetch_assoc();

        $result->free();
        $stmt->close();
        return $row ? self::crearValoracionDesdeFila($row) : null;
    }

    public static function crear($producto_id, $usuario_id, $valoracion, $comentario) {
        global $conn;

        $stmt = $conn->prepare("
            INSERT INTO valoraciones
            (producto_id, usuario_id, valoracion, comentario, utilidad)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iiis",
           $producto_id, $usuario_id, $valoracion, $comentario
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public static function borrarDeUsuario($valoracion_id, $usuario_id) {
        global $conn;

        $stmt = $conn->prepare("
            DELETE FROM valoraciones WHERE id = ? AND usuario_id = ?
        ");
         $stmt->bind_param(
            "ii",
           $valoracion_id, $usuario_id
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}