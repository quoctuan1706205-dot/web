<?php
require_once "config/db.php";

$sql = "SELECT * FROM carriers";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách hãng vận chuyển</title>
</head>
<body>
    <h1>Danh sách hãng vận chuyển</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Mã hãng</th>
            <th>Tên hãng</th>
            <th>Trạng thái</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['code']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['status']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>