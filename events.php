<?php
include 'config.php';

// Add Event
if (isset($_POST['add_event'])) {
    $evName = $_POST['evName'];
    $evDate = $_POST['evDate'];
    $evFee  = $_POST['evFee'];
    $connection->query("INSERT INTO events (evName, evDate, evFee) 
                        VALUES ('$evName', '$evDate', '$evFee')");
    header("Location: events.php");
    exit;
}

// Update Event
if (isset($_POST['update_event'])) {
    $evCode = $_POST['evCode'];
    $evName = $_POST['evName'];
    $evDate = $_POST['evDate'];
    $evFee  = $_POST['evFee'];

    $connection->query("UPDATE events SET
                        evName='$evName',
                        evDate='$evDate',
                        evFee='$evFee'
                        WHERE evCode='$evCode'");
    header("Location: events.php");
    exit;
}

// Delete Event
if (isset($_GET['delete_event'])) {
    $id = $_GET['delete_event'];
    $connection->query("DELETE FROM events WHERE evCode='$id'");
    header("Location: events.php");
    exit;
}

// Load event for editing
$edit_event = null;
if (isset($_GET['edit_event'])) {
    $evCode = $_GET['edit_event'];
    $result = $connection->query("SELECT * FROM events WHERE evCode='$evCode'");
    $edit_event = $result->fetch_assoc();
}

// Search functionality
$where = "";
if (isset($_POST['search_event'])) {
    $keyword = $_POST['keyword'];
    $where = "WHERE evCode='$keyword' OR evName LIKE '%$keyword%'";
}

// Fetch events (filtered or all)
$events = $connection->query("SELECT * FROM events $where");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Events Management</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        h1 { text-align: center; font-size: 20px; }
        .wrapper { max-width: 700px; margin: auto; }
        .box {
            background: #fff;
            padding: 15px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }
        label { display: block; margin-top: 8px; font-size: 14px; }
        input { width: 100%; padding: 7px; border: 1px solid #ccc; margin-top: 3px; }
        button { background: #4CAF50; padding: 7px 12px; border: none; color: #fff; margin-top: 10px; cursor: pointer; }
        button:hover { background: #45a049; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 7px; font-size: 14px; }
        th { background: #eee; }
        a { text-decoration: none; }
    </style>
</head>
<body>

<div class="wrapper">
    <h1>Events Management</h1>

    <div style="text-align:center;">
        <a href="index.php">Back to Dashboard</a>
    </div>

    <!-- ADD / EDIT EVENT -->
    <div class="box">
        <?php if ($edit_event): ?>
            <h3>Edit Event</h3>
            <form method="POST">
                <input type="hidden" name="evCode" value="<?= $edit_event['evCode'] ?>">
                <label>Event Name:</label>
                <input type="text" name="evName" value="<?= $edit_event['evName'] ?>" required>

                <label>Event Date:</label>
                <input type="date" name="evDate" value="<?= $edit_event['evDate'] ?>" required>

                <label>Event Fee:</label>
                <input type="number" name="evFee" value="<?= $edit_event['evFee'] ?>" required>

                <button type="submit" name="update_event">Update Event</button>
            </form>
            <a href="events.php">Cancel</a>
        <?php else: ?>
            <h3>Add Event</h3>
            <form method="POST">
                <input type="hidden" name="add_event" value="1">
                <label>Event Name:</label>
                <input type="text" name="evName" required>

                <label>Event Date:</label>
                <input type="date" name="evDate" required>

                <label>Event Fee:</label>
                <input type="number" name="evFee" required>

                <button type="submit">Add Event</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- SEARCH -->
    <div class="box">
        <form method="POST" style="display:flex; gap:5px;">
            <input type="text" name="keyword" placeholder="Search by Code or Name" required>
            <button type="submit" name="search_event">Search</button>
        </form>
    </div>

    <!-- EVENTS TABLE -->
    <div class="box">
        <h3>All Events</h3>
        <table>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Date</th>
                <th>Fee</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $events->fetch_assoc()): ?>
            <tr>
                <td><?= $row['evCode'] ?></td>
                <td><?= $row['evName'] ?></td>
                <td><?= $row['evDate'] ?></td>
                <td>$<?= $row['evFee'] ?></td>
                <td>
                    <a href="?edit_event=<?= $row['evCode'] ?>"><button class="btn-edit">Edit</button></a>
                    <a href="?delete_event=<?= $row['evCode'] ?>" onclick="return confirm('Delete this event?')">
                        <button class="btn-delete">Delete</button>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
