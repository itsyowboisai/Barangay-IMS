<?php
include "connection.php";

// ---------------- ADD RESIDENT ----------------
if(isset($_POST['add'])){
    $lastname  = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $birthdate = $_POST['birthdate'];
    $purok     = $_POST['purok'];
    $contact   = $_POST['contact'];
    $gender    = $_POST['gender'];
    $tribe     = $_POST['tribe'];

    mysqli_query($conn, "INSERT INTO residentsrecordstable
        (Lastname, Firstname, Birthdate, Purok, Contact, Gender, Tribe)
        VALUES ('$lastname','$firstname','$birthdate','$purok','$contact','$gender','$tribe')");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// ---------------- DELETE RESIDENT ----------------
if(isset($_POST['delete_id'])){
    $delete_id = $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM residentsrecordstable WHERE ID='$delete_id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// ---------------- UPDATE RESIDENT ----------------
if(isset($_POST['update'])){
    $id        = $_POST['id'];
    $lastname  = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $birthdate = $_POST['birthdate'];
    $purok     = $_POST['purok'];
    $contact   = $_POST['contact'];
    $gender    = $_POST['gender'];
    $tribe     = $_POST['tribe'];

    mysqli_query($conn, "UPDATE residentsrecordstable SET
        Lastname='$lastname',
        Firstname='$firstname',
        Birthdate='$birthdate',
        Purok='$purok',
        Contact='$contact',
        Gender='$gender',
        Tribe='$tribe'
        WHERE ID='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// ---------------- SHOW FORM ----------------
$showAddForm = isset($_GET['action']) && $_GET['action'] == 'add';
$showEditForm = isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id']);
if($showEditForm){
    $id = $_GET['id'];
    $editRes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM residentsrecordstable WHERE ID='$id'"));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Residents Records</title>
<style>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f0f2f5;
    padding:20px;
    margin:0;
}

/* Container to center the content and limit width */
.container{
    max-width: 1000px;   /* Adjust max width */
    margin: 0 auto;      /* Center horizontally */
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

/* Headings */
h2,h3{ color:#0066cc; text-align:center; }

/* Table Styles */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    font-size:15px;
}
th, td{ padding:14px 16px; text-align:left; }
th{ background:#0066cc; color:#fff; text-transform:uppercase; font-size:14px; letter-spacing:0.5px; }
tr:nth-child(even){ background:#f5f9ff; }
tr:hover{ background:#e8f1ff; }

/* Buttons */
.btn{
    padding:6px 12px;
    border:none;
    border-radius:6px;
    font-size:13px;
    font-weight:bold;
    cursor:pointer;
    color:white;
    text-decoration:none;
}
.btn-edit{ background:#28a745; }
.btn-delete{ background:#dc3545; margin-left:6px; }
.btn-edit:hover{ background:#218838; }
.btn-delete:hover{ background:#c82333; }
.add-btn{
    display:inline-block;
    margin-bottom:15px;
    padding:10px 18px;
    background:#0066cc;
    color:#fff;
    font-weight:bold;
    text-decoration:none;
    border-radius:6px;
}
.add-btn:hover{ background:#0052a3; }

/* Forms */
form input, form select{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:6px;
    border:1px solid #ccc;
    box-sizing:border-box;
}
form button{
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}
form .btn-cancel{ background:#dc3545; color:white; text-decoration:none; padding:10px 15px; border-radius:6px; }
form .btn-submit{ background:#28a745; color:white; }

/* Make table scrollable on smaller screens */
.table-wrapper{
    overflow-x:auto;
}

/* Responsive adjustments */
@media screen and (max-width:768px){
    h2,h3{ font-size:18px; }
    table th, table td{ padding:10px; font-size:13px; }
    .add-btn{ padding:8px 12px; font-size:14px; }
    form input, form select{ padding:8px; }
}
</style>

</style>
</head>
<body>

<h2>Residents Records</h2>

<?php if($showAddForm): ?>
<!-- ADD RESIDENT FORM -->
<h3>Add Resident</h3>
<form method="POST">
    <input type="text" name="lastname" placeholder="Lastname" required>
    <input type="text" name="firstname" placeholder="Firstname" required>
    <input type="date" name="birthdate" required>
    <input type="text" name="purok" placeholder="Purok" required>
    <input type="text" name="contact" placeholder="Contact" required>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>
    <input type="text" name="tribe" placeholder="Tribe">
    <button type="submit" name="add" class="btn-submit">Add</button>
    <a href="<?= $_SERVER['PHP_SELF']; ?>" class="btn-cancel">Cancel</a>
</form>

<?php elseif($showEditForm): ?>
<!-- EDIT RESIDENT FORM -->
<h3>Edit Resident</h3>
<form method="POST">
    <input type="hidden" name="id" value="<?= $editRes['ID']; ?>">
    <input type="text" name="lastname" placeholder="Lastname" value="<?= htmlspecialchars($editRes['Lastname']); ?>" required>
    <input type="text" name="firstname" placeholder="Firstname" value="<?= htmlspecialchars($editRes['Firstname']); ?>" required>
    <input type="date" name="birthdate" value="<?= $editRes['Birthdate']; ?>" required>
    <input type="text" name="purok" placeholder="Purok" value="<?= htmlspecialchars($editRes['Purok']); ?>" required>
    <input type="text" name="contact" placeholder="Contact" value="<?= htmlspecialchars($editRes['Contact']); ?>" required>
    <select name="gender" required>
        <option value="Male" <?= $editRes['Gender']=='Male'?'selected':''; ?>>Male</option>
        <option value="Female" <?= $editRes['Gender']=='Female'?'selected':''; ?>>Female</option>
    </select>
    <input type="text" name="tribe" placeholder="Tribe" value="<?= htmlspecialchars($editRes['Tribe']); ?>">
    <button type="submit" name="update" class="btn-submit">Update</button>
    <a href="<?= $_SERVER['PHP_SELF']; ?>" class="btn-cancel">Cancel</a>
</form>

<?php else: ?>
<!-- RESIDENTS TABLE -->
<a href="?action=add" class="add-btn">+ Add Resident</a>
<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>Lastname</th>
            <th>Firstname</th>
            <th>Birthdate</th>
            <th>Purok</th>
            <th>Contact</th>
            <th>Gender</th>
            <th>Tribe</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM residentsrecordstable");
    while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?= htmlspecialchars($row['Lastname']); ?></td>
        <td><?= htmlspecialchars($row['Firstname']); ?></td>
        <td><?= htmlspecialchars($row['Birthdate']); ?></td>
        <td><?= htmlspecialchars($row['Purok']); ?></td>
        <td><?= htmlspecialchars($row['Contact']); ?></td>
        <td><?= htmlspecialchars($row['Gender']); ?></td>
        <td><?= htmlspecialchars($row['Tribe']); ?></td>
        <td>
            <a href="?action=edit&id=<?= $row['ID']; ?>" class="btn-edit btn">Edit</a>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="delete_id" value="<?= $row['ID']; ?>">
                <button type="submit" class="btn-delete btn" onclick="return confirm('Are you sure?');">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php endif; ?>

</body>
</html>
