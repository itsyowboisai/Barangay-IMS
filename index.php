<?php
include "./include/connection.php";
include "./include/header.php";

/* ===== COUNTS ===== */
$residentsCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM residentsrecordstable")
)['total'];

$maleCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM residentsrecordstable WHERE Gender='Male'")
)['total'];

$femaleCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM residentsrecordstable WHERE Gender='Female'")
)['total'];

$officialsCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM officials")
)['total'];
?>
<style>
.dashboard{
    max-width:1100px;
    margin:40px auto;
    padding:0 15px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
}

.card-box{
    background:#ffffff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    text-align:center;
}

.card-box h2{
    margin:0;
    font-size:36px;
    color:#0066cc;
}

.card-box p{
    margin-top:8px;
    font-weight:600;
    color:#555;
}

/* OFFICIALS */
.section{
    margin-top:50px;
}

.official-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
    gap:20px;
}

.official-card{
    background:#fff;
    padding:18px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    text-align:center;
    background:#F9FAFB;
}
</style>
<div class="dashboard">

<h1>📊Barangay Dashboard</h1>
<hr>

<div class="cards">
    <div class="card-box">
        <h2><?php echo $residentsCount; ?></h2>
        <p>👨‍👩‍👧‍👦Total Residents</p>
    </div>

    <div class="card-box">
        <h2><?php echo $maleCount; ?></h2>
        <p>👨Male Residents</p>
    </div>

    <div class="card-box">
        <h2><?php echo $femaleCount; ?></h2>
        <p>👩Female Residents</p>
    </div>

    <div class="card-box">
        <h2><?php echo $officialsCount; ?></h2>
        <p>🏛️Barangay Officials</p>
    </div>
</div>

<!-- OFFICIALS LIST -->
<div class="section">
<h3>Barangay Officials</h3>

<div class="official-grid">
<?php
$officials = mysqli_query($conn, "SELECT * FROM officials");

while($row = mysqli_fetch_assoc($officials)){
?>
    <div class="official-card">
        <strong><?php echo $row['Fullname']; ?></strong><br>
        <small><?php echo $row['Position']; ?></small>
    </div>
<?php } ?>
</div>
</div>

</div>
<hr>
<?php include "./include/footer.php"; ?>