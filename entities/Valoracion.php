<?php
class Valoracion {

    private $id;
    private $producto_id;
    private $usuario_id;
    private $valoracion;
    private $comentario;
    private $utilidad;
    private $username;
    private $nombre;
    private $apellidos;

    public function __construct($id, $producto_id, $usuario_id, $valoracion, $comentario, $utilidad, $username = '', $nombre = '', $apellidos = '') {
        $this->id = $id;
        $this->producto_id = $producto_id;
        $this->usuario_id = $usuario_id;
        $this->valoracion = $valoracion;
        $this->comentario = $comentario;
        $this->utilidad = $utilidad;
        $this->username = $username;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
    }

    public function getId() {
        return $this->id;
    }

    public function getProductoID() {
        return $this->producto_id;
    }

    public function getUsuarioId() {
        return $this->usuario_id;
    }

    public function getValoracion() {
        return $this->valoracion;
    }

    public function getUtilidad() {
        return $this->utilidad;
    }

    public function getComentario() {
        return $this->comentario;
    }

    public function getUsername() {
        return $this->username;
    }

    public function getNombreComnpleto() {
        return trim($this->nombre . '' . $this->apellidos);
    }

}