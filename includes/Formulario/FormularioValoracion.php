<?php
namespace es\ucm\fdi\aw\Formulario;

require_once __DIR__.'/Formulario.php';
require_once __DIR__.'/../ValoracionDAO.php';

class FormularioValoracion extends Formulario
{
     private $producto_id;
     private $usuario_id;
   
    public function __construct($producto_id, $usuario_id)
    {
        $this->producto_id=(int)$producto_id;
        $this->usuario_id=(int)$usuario_id;

        parent :: __construct('formValoracion_' . $this->producto_id);
    }

    protected function generaCamposFormulario(&$datos)
    {
        $valoracion = (int) ($datos['valoracion'] ?? 5);
        $comentario = ($datos['comentario'] ?? '');
        return '
        <h2>Nueva valoración</h2>
      <label for="valoracion">Valoración:</label>
      <select name="valoracion" id="valoracion">
        <option value="1" ' .  ($valoracion == 1 ? 'selected' : '') . '>1</option>
        <option value="2"' .  ($valoracion == 2 ? 'selected' : '') . '>2</option>
        <option value="3"' .  ($valoracion == 3 ? 'selected' : '') . '>3</option>
        <option value="4"' .  ($valoracion == 4 ? 'selected' : '') . '>4</option>
        <option value="5"' .  ($valoracion == 5 ? 'selected' : '') . '>5</option>
      </select>

      <label for="comentario">Comentario:</label>
      <input type="text" name="comentario" id="comentario" value=" '. htmlspecialchars($comentario, ENT_QUOTES, 'UTF-8') . '">

    <br><br>

      <input type="submit" value="Enviar valoración">';
    }

    protected function procesaFormulario(&$datos) {
        $this->errores = [];
        $valoracion = filter_var($datos['valoracion'] ?? null, FILTER_VALIDATE_INT);
        $comentario = trim($datos['comentario'] ?? '');

        if ($valoracion === false || $valoracion< 1 || $valoracion > 5) {
            $this->errores[] = 'La valoracion debe estaqr entre 1 y 5.';
            return;
        }
        if ($comentario === '') {
            $this->errores[] = 'Debes escribir un comentario.';
            return;
        }
        if (\ValoracionDAO :: getByProductoUsuario($this->producto_id, $this->usuario_id)) {
            $this->errores[] = 'Ya has valorado este prodcuto.';
            return;
        }
        $ok = \ValoracionDAO :: crear($this->producto_id, $this->usuario_id, $valoracion, $comentario);

        if (!$ok) {
            $this->errores[] = 'No se pudo guardar la valoracion.';
            return;
        }

        $this->urlRedireccion = 'detalle_producto.php?id=' . $this->producto_id . '#valoraciones';
    }
}