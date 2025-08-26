<!------------------------------------------------------------------------------------------------>
<!--------- Archivo para Cambio de contraseña desde opcion forgot password ----------------------->
<!------------------------------------------------------------------------------------------------>
<?php
  $page_title = 'Cambiar contraseña';
  require_once('includes/load.php');
?>

<?php
/*------------ Verifica que el update no este vacio-----------------*/
  if(isset($_POST['update'])){

    $req_fields = array('new-password','old-password','id' );
    validate_fields($req_fields);

    if(empty($errors)){

/*---------|| Valida que ambas ingresadas por el usuario sean iguales ----------------------*/ 
 

             if(($_POST['old-password']) !== ($_POST['new-password']) ){
               $session->msg('d', "Las contraseñas no coinciden");
               redirect('change_recovery.php',false);
             }
/*-------------------|| Funcion para actualizar la contraseña una -------------------------------*/ 
  /*------------------- vez validada la opcion anterior||--------------------------------------*/

            $id = (int)$_POST['id'];
            $new = remove_junk($db->escape(sha1($_POST['new-password'])));
            $sql = "UPDATE users SET password ='{$new}' WHERE id='{$db->escape($id)}'";
            $result = $db->query($sql);
  /*------------------------------------- FIN -------------------------------------------*/


  /*-------------------|| Posibles resultados ------------------------------------------------------*/ 
  /*------------------- dependiendo de los datos ingresados ||--------------------------------------*/
                if($result && $db->affected_rows() === 1):
                  $session->logout();
                  $session->msg('s',"Inicia sesión con tu nueva contraseña.");
                  redirect('index.php', false);
                else:
                  $session->msg('d',' Lo siento, actualización falló.');
                  redirect('change_recovery.php', false);
                endif;
    } else {
      $session->msg("d", $errors);
      redirect('change_recovery.php',false);
    }
  }
  /*----------------------------------- FIN -------------------------------------------------------- */
?>
<!---------------------------------------------------------------------------------------------------------->
<!------------ Formulario para ingresar nueva contraseña y validar dicha contraseña ------------------------>
<!---------------------------------------------------------------------------------------------------------->

<?php $user = current_user(); ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title><?php if (!empty($page_title))
           echo remove_junk($page_title);
            elseif(!empty($user))
           echo ucfirst($user['name']);
            else echo "Sistema Adminventary";?>
    </title>
	
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
    <link rel="stylesheet" href="libs/css/main.css" />
  </head>
  <body>
<!-------------------------------------------------------------------------------------->
<!---------------- FORMULARIO PARA CAMBIAR LA CONTRASENIA ------------------------------>
<!--------------------------------------------------------------------------------------> 
<div class="login-page">
    <div class="text-center">
       <h3>Cambiar contraseña</h3>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="change_recovery.php" class="clearfix">
        <div class="form-group">
              <label for="newPassword" class="control-label">Nueva contraseña</label>
              <input type="password" class="form-control" name="new-password" placeholder="Nueva contraseña">
        </div>
        <div class="form-group">
              <label for="oldPassword" class="control-label">Repita la contraseña</label>
              <input type="password" class="form-control" name="old-password" placeholder="Repetir contraseña">
        </div>
        <div class="form-group clearfix">
               <input type="hidden" name="id" value="<?php echo (int)$user['id'];?>">
                <button type="submit" name="update" class="btn btn-info">Cambiar</button>
        </div>
    </form>
<!------------------------------------ FIN FORMULARIO --------------------------->
</div>
</body>

