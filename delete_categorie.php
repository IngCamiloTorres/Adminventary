<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA ELIMINAR CATEGORIAS ----------------------->
<!----------------------------------------------------------------->

<?php
  require_once('includes/load.php');
  // Verificar el nivel de permiso para la pagina
  page_require_level(1);
?>
<?php
/*Inicio de consulta por id, las consultas
se realizan en el archivo SQL, aqui solo manda la id por parametro. */
  $categorie = find_by_id('categories',(int)$_GET['id']);
  if(!$categorie){
    $session->msg("d","ID de la categoría falta.");
    redirect('categorie.php');
  }
?>
<?php
/* Una vez encontrada la Id, procede a eliminarla con otra consulta*/
  $delete_id = delete_by_id('categories',(int)$categorie['id']);
  if($delete_id){
      $session->msg("s","Categoría eliminada");
      redirect('categorie.php');
  } else {
      $session->msg("d","Eliminación falló");
      redirect('categorie.php');
  }
?>
