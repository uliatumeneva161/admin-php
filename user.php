<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user</title>
</head>
<body>
    <h1>Желаете оставить заявку на обучение?</h1>
    <form method="POST">
        <input type="text" name="course" placeholder="course">
        <input type="text" name="time" placeholder="time">
        <select name="oplata" required>
             <option value="" selected disabled>Способ</option>
            <option value="Наличка">Наличка</option>
             <option value="Карта">Карта</option>
        </select>
        <!-- <input type="text" name="oplata" placeholder="oplata"> -->
        <button>оставить заявку</button>
    </form>

    <?php
    $sms = '';
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        require('./db.php');

        $course = $_POST['course'];
        $time = $_POST['time'];
        $oplata = $_POST['oplata'];
        // $oplata = isset($_POST['oplata']) ? $_POST['oplata'] : '';
        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare("INSERT INTO applications (user_id, course, time, oplata, status) VALUES(?,?,?,?, ?)");
        $status = 'Новая';

        $stmt->bind_param('issss', $user_id, $course, $time, $oplata, $status);
        if($stmt->execute()){
            $sms = 'ok!';
        }else{
             $sms = 'NO ok :( ';
        }

        $stmt->close();


    }

    ?>
</body>
</html>