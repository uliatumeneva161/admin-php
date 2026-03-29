<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
</head>
<body>
    <h1>Заявки</h1>

    <?php
    require('./db.php');

     if(isset($_POST['update_status']) && isset($_POST['new_status']) && isset($_POST['application_id'])){
        $status = $_POST['new_status'];
        $id = $_POST['application_id'];

        $sql2 = "UPDATE applications SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql2);
        $stmt->bind_param("si", $status, $id);

         
        if ($stmt->execute()) {
            echo "<p style='color: green;'>Статус заявки #$id обновлен на '$status'</p>";
            // header("Refresh:1");
           
        } else {
            echo "<p style='color: red;'>Ошибка обновления статуса</p>";
        }
        $stmt->close();
    }


     $sql = "SELECT a.*, u.login, u.fio, u.phone, u.email 
            FROM applications a 
            JOIN users u ON a.user_id = u.id";
    
    $stmt = $conn->query($sql);
   

    if($stmt->num_rows >0){
       
        echo "<table><tr>
        <th>ID</th>
                <th>Пользователь</th>
                <th>ФИО</th>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Способ оплаты</th>
                <th>Статус</th>
                <th>Действия</th>
</tr>";
while( $row = $stmt->fetch_assoc()){
 echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['user_id'] . "</td>";
        echo "<td>" . ($row['fio'] ?? '') . "</td>";
        echo "<td>" . $row['course'] . "</td>";
        echo "<td>" . $row['time'] . "</td>";
        echo "<td>" . $row['oplata'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>
         
         <form method='POST' style='display:inline;'>
                    <input type='hidden' name='application_id' value='" . $row['id'] . "'>
                    <select name='new_status'>
                        <option value='Новая' " . ($row['status'] == 'Новая' ? 'selected' : '') . ">Новая</option>
                        <option value='Идет обучение' " . ($row['status'] == 'Идет обучение' ? 'selected' : '') . ">Идет обучение</option>
                        <option value='Обучение завершено' " . ($row['status'] == 'Обучение завершено' ? 'selected' : '') . ">Обучение завершено</option>
                    </select>
                    <button type='submit' name='update_status'>Обновить</button>
                </form>

        </td>";
        echo "</tr>";
    }
    echo "</table>";
}else {
    echo "Нет заявок";
}

   
   
    ?>
</body>
</html>