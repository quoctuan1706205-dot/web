<?php
require_once "config/db.php";

$shipment = null;
$logs = null;
$message = "";

if (isset($_GET["tracking_code"])) {
    $tracking_code = trim($_GET["tracking_code"]);

    if ($tracking_code == "") {
        $message = "Vui lòng nhập mã vận đơn";
    } else {
        $sql = "SELECT shipments.*,
                       carrier_services.service_name,
                       carriers.name AS carrier_name
                FROM shipments
                JOIN carrier_services ON shipments.carrier_service_id = carrier_services.id
                JOIN carriers ON carrier_services.carrier_id = carriers.id
                WHERE shipments.tracking_code = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $tracking_code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $shipment = mysqli_fetch_assoc($result);

        if ($shipment) {
            $log_sql = "SELECT * FROM tracking_logs
                        WHERE shipment_id = ?
                        ORDER BY logged_at DESC";

            $stmt = mysqli_prepare($conn, $log_sql);
            mysqli_stmt_bind_param($stmt, "i", $shipment["id"]);
            mysqli_stmt_execute($stmt);
            $logs = mysqli_stmt_get_result($stmt);
        } else {
            $message = "Không tìm thấy vận đơn";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tra cứu vận đơn</title>
    <link href="css/styles.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width: 800px;">
    <h2>Tra cứu vận đơn</h2>

    <form method="GET" class="mb-4">
        <div class="mb-3">
            <label>Mã vận đơn</label>
            <input type="text" name="tracking_code" class="form-control"
                   placeholder="Ví dụ: TRK1001"
                   value="<?= isset($_GET["tracking_code"]) ? htmlspecialchars($_GET["tracking_code"]) : "" ?>">
        </div>

        <button type="submit" class="btn btn-primary">Tra cứu</button>
        <a href="index.php" class="btn btn-secondary">Trang chủ</a>
    </form>

    <?php if ($message != "") { ?>
        <div class="alert alert-warning">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php } ?>

    <?php if ($shipment) { ?>
        <div class="card mb-4">
            <div class="card-header">
                <strong>Thông tin vận đơn</strong>
            </div>

            <div class="card-body">
                <p><strong>Mã tracking:</strong> <?= htmlspecialchars($shipment["tracking_code"]) ?></p>
                <p><strong>Người gửi:</strong> <?= htmlspecialchars($shipment["sender_name"]) ?></p>
                <p><strong>Người nhận:</strong> <?= htmlspecialchars($shipment["receiver_name"]) ?></p>
                <p><strong>Hãng:</strong> <?= htmlspecialchars($shipment["carrier_name"]) ?></p>
                <p><strong>Dịch vụ:</strong> <?= htmlspecialchars($shipment["service_name"]) ?></p>
                <p><strong>Loại đơn:</strong> <?= htmlspecialchars($shipment["type"]) ?></p>
                <p><strong>Trạng thái:</strong> <?= htmlspecialchars($shipment["status"]) ?></p>
                <p><strong>Ngày tạo:</strong> <?= htmlspecialchars($shipment["created_at"]) ?></p>
            </div>
        </div>

        <h4>Lịch sử vận chuyển</h4>

        <table class="table table-bordered">
            <tr>
                <th>Trạng thái</th>
                <th>Địa điểm</th>
                <th>Thời gian</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($logs)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row["status_update"]) ?></td>
                    <td><?= htmlspecialchars($row["location"]) ?></td>
                    <td><?= htmlspecialchars($row["logged_at"]) ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</div>

</body>
</html>