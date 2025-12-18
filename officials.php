<?php
include "./include/connection.php";



if(isset($_POST['save'])){
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);

    $query = "INSERT INTO officials (Fullname, Position)
              VALUES ('$fullname', '$position')";

    mysqli_query($conn, $query);
    header("Location: officials.php");
    exit;
}

if(isset($_GET['delete'])){
    $fullname = mysqli_real_escape_string($conn, $_GET['fullname']);
    $position = mysqli_real_escape_string($conn, $_GET['position']);

    mysqli_query($conn, "
        DELETE FROM officials 
        WHERE Fullname = '$fullname' 
        AND Position = '$position'
        LIMIT 1
    ");

    header("Location: officials.php");
    exit;
}

?>
<?php include ("include/header.php"); ?>
<style>

.btn-primary{
    padding:12px 25px;
    background:#0066cc;
    color:#fff;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
    margin-bottom:25px;
    font-size:16px;
    transition:0.3s;
}
.btn-primary:hover{
    background:#004c99;
    transform: translateY(-2px);
}


.modal {
  display: none; 
  position: fixed; 
  z-index: 999; 
  left: 0;
  top: 0;
  width: 100%;
  height: 100%; 
  overflow: auto;
  background: rgba(0,0,0,0.6);
  animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from {opacity:0;}
    to {opacity:1;}
}

.modal-content {
  background: #fff;
  margin: 8% auto;
  padding: 30px 25px;
  border-radius: 15px;
  max-width: 450px;
  box-shadow:0 8px 25px rgba(0,0,0,0.15);
  position: relative;
  animation: slideDown 0.3s;
}

@keyframes slideDown {
    from {transform: translateY(-20px); opacity:0;}
    to {transform: translateY(0); opacity:1;}
}


.close {
  position: absolute;
  top: 12px;
  right: 18px;
  font-size: 28px;
  font-weight: bold;
  color:#333;
  cursor:pointer;
}
.close:hover { color:#0066cc; }


.modal-content input, .modal-content select {
    width:100%;
    padding:12px 15px;
    margin-bottom:20px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
    transition:0.3s;
}
.modal-content input:focus, .modal-content select:focus {
    border-color:#0066cc;
    box-shadow:0 0 8px rgba(0,102,204,0.2);
    outline:none;
}


.modal-content button {
    width:100%;
    background:#0066cc;
    color:#fff;
    padding:12px;
    font-size:16px;
    font-weight:600;
    border:none;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}
.modal-content button:hover {
    background:#004c99;
    transform: translateY(-2px);
}


.official-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:25px;
    margin-top:15px;
}


.card {
    background: #f7f9fc;
    border-radius:15px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.3s;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}
.card:hover{
    transform: translateY(-5px);
    box-shadow:0 12px 28px rgba(0,0,0,0.12);
}
.card-header h4{
    margin:0;
    font-size:18px;
    color:#003366;
}
.card-header p{
    margin:5px 0 0;
    font-size:14px;
    color:#555;
    font-weight:500;
}
.card-footer{
    margin-top:20px;
    display:flex;
    justify-content:center;
}
.delete-btn{
    background:#dc3545;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
.delete-btn:hover{
    background:#b52a37;
    transform: translateY(-2px);
}


</style>

<div class="official-container">


<div class="official-container">

 
  <button id="openModalBtn" class="btn-primary">+ Add Barangay Official</button>

 
  <div id="addOfficialModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h2>Add Barangay Official</h2>
      <form method="post">
          <label>Full Name</label>
          <input type="text" name="fullname" required>

          <label>Position</label>
          <select name="position" required>
              <option value="">Select Position</option>
              <option>Barangay Captain</option>
              <option>Barangay Secretary</option>
              <option>Barangay Treasurer</option>
              <option>Kagawad</option>
              <option>SK Chairman</option>
          </select>

          <button type="submit" name="save">Save Official</button>
      </form>
    </div>
  </div>

  
  <h2>Barangay Officials</h2>
  <div class="official-grid">
    <?php
    $query = "SELECT * FROM officials ORDER BY Fullname DESC";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="card">
            <div class="card-header">
                <h4><?php echo $row['Fullname']; ?></h4>
                <p><?php echo $row['Position']; ?></p>
            </div>
            <div class="card-footer">
                <a href="?delete=1&fullname=<?php echo urlencode($row['Fullname']); ?>&position=<?php echo urlencode($row['Position']); ?>" onclick="return confirm('Delete this official?');">
                    <button class="delete-btn">Delete</button>
                </a>
            </div>
        </div>
    <?php } ?>
  </div>
</div>
<script>
const modal = document.getElementById("addOfficialModal");
const btn = document.getElementById("openModalBtn");
const span = document.getElementsByClassName("close")[0];

btn.onclick = () => { modal.style.display = "block"; }
span.onclick = () => { modal.style.display = "none"; }
window.onclick = (e) => { if(e.target == modal) modal.style.display = "none"; }
</script>

<hr>
<?php include "./include/footer.php"; ?>
