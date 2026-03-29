<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>vhod</h1>
    <p>no acc?</p>
     <?php

    $err = '';

   if($_SERVER['REQUEST_METHOD']==='POST'){
        require('./db.php');

        $login = $_POST['login'];
        $pass = $_POST['pass'];

         $stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
         $stmt->bind_param('s', $login);
         $stmt->execute();

         $result = $stmt->get_result();
         if($result->num_rows === 1){
             $user = $result->fetch_assoc();

             if(password_verify($pass, $user['pass'])){

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['user_pass'] = $user['pass'];
                $_SESSION['user_role'] = $user['role'];

                if($user['role'] === 'admin'){
                    header('Location: admin.php');
                
                }else{
                header('Location: user.php');
                 
                }
               exit;
             }

         }else{
             $err = 'not found';
         }
   }
    
    ?>
    <a href="reg.php">reg !</a>

    <form method="POST" id="form">
        <input type="text" name="login">
        <input type="text"name="pass">
        <button>login</button>
    </form>
    <p><?php echo $err; ?></p>
</body>
</html>