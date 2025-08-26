<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA ELIMINAR MEDIA ----------------------->
<!----------------------------------------------------------------->



<?php
  require_once('includes/load.php');
  // Verificar el nivel de permiso para la pagina
  page_require_level(2);
?>
<?php
//Busca la el archivo y lo elimina de el sistema
// Se hace con consulta s hechas en SQL en archivo SQL.PHP
  $find_media = find_by_id('media',(int)$_GET['id']);
  $photo = new Media();
//POSIBLES ACCIONES
  if($photo->media_destroy($find_media['id'],$find_media['file_name'])){
      $session->msg("s","Se ha eliminado la foto.");
      redirect('media.php');
  } else {
      $session->msg("d","Se ha producido un error en la eliminación de fotografías.");
      redirect('media.php');
  }
?>
