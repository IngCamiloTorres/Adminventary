<!------------------------------------------------------------------------------------------------>
<!--------- Archivo para Cambio de contraseña de usuario desde interfaz- ------------------------->
<!------------------------------------------------------------------------------------------------>
<?php
  $page_title = 'Cambiar contraseña';
  require_once('includes/load.php');
  // Verifica que nivel de usiario tiene la session
  page_require_level(3);
?>
<!----------------------- Extrae usuario y id  con la sesion id --------------------------->
<?php $user = current_user(); ?>
<!----------------------------------- FIN ------------------------------------------------->
<?php



/*------------ Verifica que el update no este vacio-----------------*/
  if(isset($_POST['update'])){ 

    $req_fields = array('new-password','old-password','id' );
    validate_fields($req_fields);

    if(empty($errors)){
  /*-----------------|| Valida que contraseña antigua ingresada -------------------------------*/ 
  /*----------------- por el usuario y la ya registrada en la base de datos ||-------------------*/
             if(sha1($_POST['old-password']) !== current_user()['password'] ){
               $session->msg('d', "Tu antigua contraseña no coincide");
               redirect('change_password.php',false);
             }
  /*-------------------|| Funcion para actualizar la contraseña una -------------------------------*/ 
  /*------------------- vez validada la contraseña antigua ||--------------------------------------*/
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
                  redirect('change_password.php', false);
                endif;
    } else {
      $session->msg("d", $errors);
      redirect('change_password.php',false);
    }
  }
  /*----------------------------------- FIN -------------------------------------------------------- */
?>

<!---------------------------------------------------------------------------------------------------------->
<!------------------ Formulario para ingresar nueva contraseña y antigua contraseña ------------------------>

        <?php include_once('layouts/header.php'); ?>
        <div class="login-page">
            <div class="text-center">
              <h3>Cambiar contraseña</h3>
            </div>
            <?php echo display_msg($msg); ?>
              <form method="post" action="change_password.php" class="clearfix">
                <div class="form-group">
                      <label for="newPassword" class="control-label">Nueva contraseña</label>
                      <input type="password" class="form-control" name="new-password" placeholder="Nueva contraseña">
                </div>
                <div class="form-group">
                      <label for="oldPassword" class="control-label">Antigua contraseña</label>
                      <input type="password" class="form-control" name="old-password" placeholder="Antigua contraseña">
                </div>
                <div class="form-group clearfix">
                      <input type="hidden" name="id" value="<?php echo (int)$user['id'];?>">
                        <button type="submit" name="update" class="btn btn-info">Cambiar</button>
                </div>
            </form>
        </div>
<!------------------------------------ FIN ------------------------------------------------------>

<?php include_once('layouts/footer.php'); ?>
<!------------------ MAYORIA FUNCIONES SQL ESTAN EN ARCHIVO SQL.PHP ----------------------------->
