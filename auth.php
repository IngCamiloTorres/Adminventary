<!---------------------------------------------------------------------------->
<!----------- ARCHIVO PARA AUTENTIFICAR USUARIO Y CONTRASENIA --------------->
<!---------------------------------------------------------------------------->

<?php include_once('includes/load.php'); ?>
<?php
$req_fields = array('username','password' );
validate_fields($req_fields);
$username = remove_junk($_POST['username']);
$password = remove_junk($_POST['password']);

if(empty($errors)){
  //FUNCION AUTHENTICATE VERIFICA DATOS INGRESADOS, FUNCION EN ARCHIVO SQL.PHP
  $user_id = authenticate($username, $password);
  if($user_id){
    //CREAR SESION CON ID
     $session->login($user_id);
    //ACTUALIZAR EL LOGIN EN EL TIEMPO
     updateLastLogIn($user_id);
     $session->msg("s", "Bienvenido a AdmInventary.");
     redirect('home.php',false);

  } else {
    $session->msg("d", "Nombre de usuario y/o contraseña incorrecto.");
    redirect('index.php',false);
  }

} else {
   $session->msg("d", $errors);
   redirect('index.php',false);
}

?>
