<?php
include 'config.php';

// ---------- ADD PARTICIPANT ----------
if (isset($_POST['add_participant'])) {
    $partFname = $_POST['partFName'];
    $partLname = $_POST['partLName'];
    $partRate  = $_POST['partDRate'];

    $sql = "INSERT INTO participants (partFname, partLname, partRate) 
            VALUES ('$partFname', '$partLname', '$partRate')";
    
    if ($connection->query($sql) === TRUE) {
        header("Location: participants.php");
        exit;
    } else {
        echo "Error adding participant: " . $connection->error;
    }
}

// ---------- UPDATE PARTICIPANT ----------
if (isset($_POST['update_participant'])) {
    $partID    = $_POST['partID'];
    $partFname = $_POST['partFName'];
    $partLname = $_POST['partLName'];
    $partRate  = $_POST['partDRate'];

    $sql = "UPDATE participants SET
            partFname='$partFname',
            partLname='$partLname',
            partRate='$partRate'
            WHERE partID='$partID'";

    if ($connection->query($sql) === TRUE) {
        header("Location: participants.php");
        exit;
    } else {
        echo "Error updating participant: " . $connection->error;
    }
}

// ---------- DELETE PARTICIPANT ----------
if (isset($_GET['delete_participant'])) {
    $id = $_GET['delete_participant'];
    if ($connection->query("DELETE FROM participants WHERE partID='$id'") === TRUE) {
        header("Location: participants.php");
        exit;
    } else {
        echo "Error deleting participant: " . $connection->error;
    }
}

// ---------- LOAD PARTICIPANT FOR EDIT ----------
$edit_participant = null;
if (isset($_GET['edit_participant'])) {
    $id = $_GET['edit_participant'];
    $result = $connection->query("SELECT * FROM participants WHERE partID='$id'");
    $edit_participant = $result->fetch_assoc();
}

// ---------- SEARCH FUNCTIONALITY ----------
$where = "";
if (isset($_POST['search_participant'])) {
    $keyword = $_POST['keyword'];
    $where = "WHERE partID='$keyword' OR partFname LIKE '%$keyword%' OR partLname LIKE '%$keyword%'";
}

// Fetch participants (filtered or all)
$participants = $connection->query("SELECT * FROM participants $where");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Participants Management</title>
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
    <h1>Participants Management</h1>

    <div style="text-align:center;">
        <a href="index.php">Back to Dashboard</a>
    </div>

    <!-- ADD / EDIT PARTICIPANT -->
    <div class="box">
        <?php if ($edit_participant): ?>
            <h3>Edit Participant</h3>
            <form method="POST">
                <input type="hidden" name="partID" value="<?= $edit_participant['partID'] ?>">

                <label>First Name:</label>
                <input type="text" name="partFName" value="<?= $edit_participant['partFname'] ?>" required>

                <label>Last Name:</label>
                <input type="text" name="partLName" value="<?= $edit_participant['partLname'] ?>" required>

                <label>Discount Rate (%):</label>
                <input type="number" step="0.01" name="partDRate" value="<?= $edit_participant['partRate'] ?>">

                <button type="submit" name="update_participant">Update Participant</button>
            </form>
            <a href="participants.php">Cancel</a>
        <?php else: ?>
            <h3>Add Participant</h3>
            <form method="POST">
                <input type="hidden" name="add_participant" value="1">

                <label>First Name:</label>
                <input type="text" name="partFName" required>

                <label>Last Name:</label>
                <input type="text" name="partLName" required>

                <label>Discount Rate (%):</label>
                <input type="number" step="0.01" name="partDRate" value="0">

                <button type="submit">Add Participant</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- SEARCH -->
    <div class="box">
        <form method="POST" style="display:flex; gap:5px;">
            <input type="text" name="keyword" placeholder="Search by ID or Name" required>
            <button type="submit" name="search_participant">Search</button>
        </form>
    </div>

    <!-- PARTICIPANTS TABLE -->
    <div class="box">
        <h3>All Participants</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Discount</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $participants->fetch_assoc()): ?>
            <tr>
                <td><?= $row['partID'] ?></td>
                <td><?= $row['partFname'] ?></td>
                <td><?= $row['partLname'] ?></td>
                <td><?= $row['partRate'] ?>%</td>
                <td>
                    <a href="?edit_participant=<?= $row['partID'] ?>"><button class="btn-edit">Edit</button></a>
                    <a href="?delete_participant=<?= $row['partID'] ?>" onclick="return confirm('Delete this participant?')">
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
