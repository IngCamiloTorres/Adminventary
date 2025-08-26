<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA RECUPERAR CONTRASENIA -------------------->
<!----------------------------------------------------------------->

<!------------------ Lmmana archivos include--------------------------->
<?php require_once('includes/load.php'); ?>
<!--------------------------------------------------------------------->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 offset-md-4 form">

    <!---------------------------------------------------------------------------------------->
    <!---------- Formulario para responder pregunta de recuperacion Contraseña --------------->
                <form action="auth_recovery.php" method="POST">
                    <h2 class="text-center">Adminventary</h2>
                    <p class="text-center">Nombre de su primera mascota</p>
                    <?php
                        if(count($errors) > 0){
                            ?>
                            <div class="alert alert-danger text-center">
                                <?php 
                                    foreach($errors as $error){
                                        echo $error;
                                    }
                                ?>
                            </div>
                            <?php
                        }
                    ?>
        <!--------------------------- Espacio para responder la pregunta ----------------------------------->  
                    <div class="form-group">
                        <input class="form-control" type="text" name="answer" placeholder="Respuesta">
                    </div>
        <!---------------------------------------- FIN ----------------------------------------------------->               
                    <div class="form-group">
                        <input class="form-control button" type="submit" name="check-email" value="Continue">
                    </div>
                </form>
    <!------------------------------------ Fin formulario ------------------------------------------------->              
            </div>
        </div>
    </div>
    
</body>
</html>