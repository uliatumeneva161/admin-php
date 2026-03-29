<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reg</title>
</head>
<body>
    <h1>reg</h1>
    <form method="POST">
        <input type="text" required name="fio" placeholder="f">
        <input type="text" required name="login"  placeholder="l">
        <input type="text" required name="pass"  placeholder="pass">
        <input type="text" required name="phone"  placeholder="phone">
        <input type="text" required name="email"  placeholder="emai">
        <button>reg</button>
    </form>
    <?php $err = '';?>

    <p><?php echo $err;?></p>

    
    <?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require('./db.php');

        $fio = $_POST['fio'];
        $login = $_POST['login'];
        $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        $phone = $_POST['phone'];
        $email = $_POST['email'];

        $stmt = $conn->prepare("INSERT INTO users (fio, login, pass, phone, email, role) VALUES (?, ?, ?,?, ?, ?)");
        $role = 'user';

        $stmt->bind_param('ssssss', $fio, $login, $pass, $phone, $email, $role);
        
        if($stmt->execute()){
            header("Location: index.php");
            exit;

        }else{
            $err = 'jkjkjk';
        }
        
        $stmt->close();

    }
    
    ?>
    <script>
    // Очищаем ошибку при вводе в любое поле
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', () => {
            document.querySelector('p').textContent = '';
        });
    });
</script>
</body>
</html>