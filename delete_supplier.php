<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA ELIMINAR PROVEEDOR ----------------------->
<!----------------------------------------------------------------->


<?php
  require_once('includes/load.php');
  // Verificar el nivel de permiso para la pagina
  page_require_level(2);
?>
<?php
/*Inicio de consulta por id, las consultas
se realizan en el archivo SQL, aqui solo manda la id por parametro. */
  $product = find_by_id('suppliers',(int)$_GET['id']);
  if(!$product){
    $session->msg("d","ID vacío");
    redirect('supplier.php');
  }
?>
<?php
/* Una vez encontrada la Id, procede a eliminarla con otra consulta*/
  $delete_id = delete_by_id('suppliers',(int)$product['id']);
  if($delete_id){
      $session->msg("s","Producto eliminado");
      redirect('supplier.php');
  } else {
      $session->msg("d","Eliminación falló");
      redirect('supplier.php');
  }
?>
