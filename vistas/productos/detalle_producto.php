<?php

use es\ucm\fdi\aw\Formulario\FormularioValoracion;

session_start();
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/application.php';
require_once __DIR__ . '/../../includes/ProductoDAO.php';
require_once __DIR__ . '/../../includes/CategoriaDAO.php';
require_once __DIR__ . '/../../includes/ValoracionDAO.php';
require_once __DIR__ . '/../../includes/Formulario/FormularioValoracion.php';
require_once __DIR__ . '/../../includes/Formulario/FormularioEliminarValoracion.php';


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: ../pedidos/catalogo.php');
    exit();
}

$producto = ProductoDAO::getById($id);

if (!$producto) {
    header('Location: ../pedidos/catalogo.php');
    exit();
}

$categoria = CategoriaDAO::getById($producto->getCategoriaId());
$nombreCategoria = $categoria ? $categoria->getNombre() : 'Sin categoría';

$user = current_user();
$valoraciones = ValoracionDAO :: getByProducto($id);
$miValoracion = null;
$htmlFormValoracion = '';
$htmlFormEliminar = '';

if ($user && $user-> getRol() === 'cliente'){
    $miValoracion = ValoracionDAO::getByProductoUsuario($id, $user->getId());
    if (!$miValoracion){
        $formValoracion = new FormularioValoracion($id, $user->getId());
        $htmlFormValoracion =  $formValoracion->gestiona(); 
    } else {
        $formEliminar = new \es\ucm\fdi\aw\Formulario\FormularioEliminarValoracion($miValoracion-> getId(), $id, $user->getId());
        $htmlFormEliminar =  $formEliminar->gestiona(); 
    }
}

$tituloPagina = 'Detalle de Producto | Bistro FDI';
$rutaCSS = RUTA_APP . '/CSS/estilo.css';

ob_start();
?>

<main>
    <div class="panel">
        <h2>Detalles de <?= htmlspecialchars($producto->getNombre()) ?></h2>
        
        <div class="producto-detalle-contenedor">
            <?php if ($producto->getImagen()): ?>
                <div class="producto-imagen">
                    <img src="<?= htmlspecialchars(RUTA_APP . '/' . $producto->getImagen()) ?>" alt="<?= htmlspecialchars($producto->getNombre()) ?>">
                </div>
            <?php endif; ?>
            
            <div class="producto-info">
                <p><strong>Categoría:</strong> <?= htmlspecialchars($nombreCategoria) ?></p>
                <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($producto->getDescripcion())) ?></p>
                <p><strong>Precio (sin IVA):</strong> <?= number_format((float)$producto->getPrecio(), 2) ?> €</p>
                <p><strong>IVA:</strong> <?= (int)$producto->getIVA() ?>%</p>
                <p class="precio-final">Precio Final: <?= number_format((float)$producto->getPrecioFinal(), 2) ?> €</p>
                
                <div class="actions-inline mt-14">
                    <a href="javascript:history.back()" class="btn">← Volver</a>
                    <a href="#valoraciones" class="btn primary"> Ver valoraciones</a>
                
                </div>
            </div>
        </div>
    </div>
    <div class="panel" id= "valoraciones">
        <h2>Valoraciones</h2>
        <?php if ($user && $user->getRol() === 'cliente'): ?>

            <?php if ($miValoracion): ?>
                <p>
                    Ya has valorado este producto.
                    <a href="#valoracion-<?= (int)$miValoracion->getId() ?>">
                        Ver tu valoracion </a>
                </p>
                <? $htmlFormEliminar ?>
            <?php else: ?>
                <?= $htmlFormValoracion ?>
            <?php endif; ?>
        <?php endif; ?>

      <?php if (count($valoraciones) > 0): ?>
    <form action="valoraciones.php" method="get">
        <input type = "hidden"
        name = "id"
        value = "<?= (int)$producto->getId() ?>">
      <ul>
         <?php foreach($valoraciones as $v): ?>
        <li id= "valoracion-<?= (int)$v->getId() ?>">
            <div>
              <button type="submit" name="incUtilidad" value="<?= (int)$v->getId() ?>"disabled><img src="<?= RUTA_APP ?>/img/arriba.svg" alt="Incrementar utilidad"></button>
              <label>Utilidad: <? (int) $v->getUtilidad() ?></label>
              <button type="submit" name="decUtilidad" value="<?= (int)$v->getId() ?>"disabled><img src="<?= RUTA_APP ?>/img/abajo.svg" alt="Decrementar utilidad"></button>
            </div>

            <div>
              <div>
                <label>id: <?= (int)$v->getId() ?></label> 
                 </div>
                 <div>
                <label>Valoracion: <?= (int)$v->getValoracion() ?></label> 
                 </div>
                <div>
                <label>usuario: <?= escaparHtml($v->getNombreComnpleto() ?: $v->getUsername())?></label>
                 </div>
              </div>
              <div>
                <label>Comentario: <?= escaparHtml($v->getComentario())?></label>
              </div>
            </div>
        </li>
        <?php endforeach; ?>
       
      </ul>
    </form>
    <?php else: ?>
        <p> Este producto todavia no tiene valoraciones. </p>
        <?php endif; ?>
</main>

<?php
$contenidoPrincipal = ob_get_clean();
require __DIR__ . '/../../includes/plantilla.php';
?>