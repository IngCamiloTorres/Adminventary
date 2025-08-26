<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA ELIMINAR VENTAS ----------------------->
<!----------------------------------------------------------------->

<?php
  require_once('includes/load.php');
    // Verificar el nivel de permiso para la pagina
  page_require_level(3);
?>
<?php
/*Inicio de consulta por id, las consultas
se realizan en el archivo SQL, aqui solo manda la id por parametro. */
  $d_sale = find_by_id('sales',(int)$_GET['id']);
  if(!$d_sale){
    $session->msg("d","ID vacío.");
    redirect('sales.php');
  }
?>
<?php
/* Una vez encontrada la Id, procede a eliminarla con otra consulta*/
  $delete_id = delete_by_id('sales',(int)$d_sale['id']);
  if($delete_id){
      $session->msg("s","Venta eliminada.");
      redirect('sales.php');
  } else {
      $session->msg("d","Eliminación falló");
      redirect('sales.php');
  }
?>
