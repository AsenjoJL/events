<?php
include 'config.php';

// Filter by event
$filter = "";
if (isset($_GET['event_filter']) && $_GET['event_filter'] != '') {
    $filter = "WHERE e.evCode = ".$connection->real_escape_string($_GET['event_filter']);
}

// Get registrations
$report = $connection->query("
    SELECT e.evName, p.partFname, p.partLname, r.regDate, r.regFeePaid, e.evFee, p.partRate
    FROM registration r
    JOIN participants p ON r.partID = p.partID
    JOIN events e ON r.evCode = e.evCode
    $filter
    ORDER BY r.regDate DESC
");

// Get summary
$stats = $connection->query("
    SELECT 
        COUNT(*) as totalReg, 
        SUM(r.regFeePaid) as totalPaid, 
        SUM(e.evFee) as totalOriginal,
        SUM(e.evFee - r.regFeePaid) as totalDiscount
    FROM registration r
    JOIN events e ON r.evCode = e.evCode
    JOIN participants p ON r.partID = p.partID
    $filter
");
$stat = $stats->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Reports</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        select { padding: 5px; }
    </style>
</head>
<body>
    <div style="text-align:center; margin-bottom: 20px;">
        <a href="index.php">Back to Dashboard</a>
    </div>

    <h1>Registration Reports</h1>

    <!-- Filter -->
    <form method="GET">
        Filter by Event:
        <select name="event_filter" onchange="this.form.submit()">
            <option value="">All Events</option>
            <?php
            $events = $connection->query("SELECT * FROM events");
            while ($e = $events->fetch_assoc()):
            ?>
                <option value="<?= $e['evCode'] ?>" <?= isset($_GET['event_filter']) && $_GET['event_filter']==$e['evCode'] ? 'selected' : '' ?>>
                    <?= $e['evName'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <!-- Table -->
    <table>
        <tr>
            <th>Event Name</th>
            <th>Participant Name</th>
            <th>Date</th>
            <th>Fee Paid</th>
            <th>Discount</th>
        </tr>
        <?php while ($row = $report->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['evName']) ?></td>
            <td><?= htmlspecialchars($row['partFname'] . ' ' . $row['partLname']) ?></td>
            <td><?= $row['regDate'] ?></td>
            <td><?= number_format($row['regFeePaid'], 2) ?></td>
            <td><?= number_format($row['evFee'] - $row['regFeePaid'], 2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Summary -->
    <h3>Summary</h3>
    Total Registrations: <?= $stat['totalReg'] ?><br>
    Total Fees Paid: <?= number_format($stat['totalPaid'], 2) ?><br>
    Total Discounts: <?= number_format($stat['totalDiscount'], 2) ?>
</body>
</html>
