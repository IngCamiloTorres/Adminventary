<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA EDITAR CATEGORIAS ------------------------>
<!----------------------------------------------------------------->



<?php
  $page_title = 'Editar categoría';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
?>
<?php
//Muestra todas las categorias.
/*Manda el nombre de la tabla para mostrarla*/
  $categorie = find_by_id('categories',(int)$_GET['id']);
  if(!$categorie){
    $session->msg("d","Missing categorie id.");
    redirect('categorie.php');
  }
  if(isset($_POST['edit_cat'])){
    $cat_name = remove_junk($db->escape($_POST['categorie-name']));
    $name = find_name($cat_name);
    
  }
/*--------------------------------------------------------------*/
/* Toma los datos enviados desde el boton, los guarda en variables 
/* y se ejecuta la funcion SQL
/*--------------------------------------------------------------*/
?>

<?php
if(isset($name) and $name == $cat_name){
  echo "<script>alert('La categoria ya existe');</script>";
  /*Toma los datos registrados en el formulario*/
}else{
  if(isset($_POST['edit_cat'])){
    $req_field = array('categorie-name');
    validate_fields($req_field);
    $cat_name = remove_junk($db->escape($_POST['categorie-name']));
       /*Guarda los datos para ser usadas en la consulta*/
    if(empty($errors)){
        /*Inicia la consulta para insertar los datos*/
          $sql = "UPDATE categories SET name='{$cat_name}'";
         $sql .= " WHERE id='{$categorie['id']}'";
       $result = $db->query($sql);
       /*Mensajes en diferentes casos*/
       if($result && $db->affected_rows() === 1) {
         $session->msg("s", "Categoría actualizada con éxito.");
         redirect('categorie.php',false);
       } else {
         $session->msg("d", "Lo siento, actualización falló.");
         redirect('categorie.php',false);
       }
    } else {
      $session->msg("d", $errors);
      redirect('categorie.php',false);
    }
  }
/*--------------------------------------------------------------*/
/* Inicio de plantilla para que el usuario ingrese los datos
/* todo esto mediante el form y el botton.
/*--------------------------------------------------------------*/
}

?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
   <div class="col-md-12">
     <?php echo display_msg($msg); ?>
   </div>
   <div class="col-md-5">
     <div class="panel panel-default">
       <div class="panel-heading">
         <strong>
           <span class="glyphicon glyphicon-th"></span>
           <span>Editando <?php echo remove_junk(ucfirst($categorie['name']));?></span>
        </strong>
       </div>
        <!--------Aqui inicia el form--------------------> 
       <div class="panel-body">
         <form method="post" action="edit_categorie.php?id=<?php echo (int)$categorie['id'];?>">
          <!--------input categorie-name--------------------> 
           <div class="form-group">
               <input type="text" class="form-control" name="categorie-name" value="<?php echo remove_junk(ucfirst($categorie['name']));?>">
           </div>
                 <!--------Funcion para validacion de acciones-------------------->
           <script type="text/javascript">
                function Confirmar()
                {
                  var respuesta = confirm("¿Estas seguro de realizar los cambios?");
                  if(respuesta==true){
                    return true;
                  }else{
                    
                    return false;
                  }
                }
              </script>
            <!--------Botton y finalizacion de form------------------->
           <button type="submit" name="edit_cat" class="btn btn-primary" onclick="return Confirmar()">Actualizar categoría</button>
       </form>
       </div>
     </div>
   </div>
</div>
<!--------Nota final--Las consultas son realizadas en el archivo llamado SQL------------------>
<!--------Se hace mediante funciones las cuales son llamadas y ejecutadas------------------>


<?php include_once('layouts/footer.php'); ?>
