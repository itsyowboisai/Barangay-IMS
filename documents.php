<?php
include "./include/connection.php";
include "./include/header.php";

$generatedData = null;

if(isset($_POST['generate'])){
    // Store POST data in a variable
    $generatedData = [
        'fullname' => htmlspecialchars($_POST['fullname']),
        'doctype' => $_POST['doctype'],
        'purpose' => htmlspecialchars($_POST['purpose']),
    ];

    // Save to session if needed (optional)
    // session_start();
    // $_SESSION['generatedData'] = $generatedData;

    // Redirect to same page to prevent resubmission
    header("Location: " . $_SERVER['PHP_SELF'] . "?generated=1&fullname=" . urlencode($generatedData['fullname']) . "&doctype=" . urlencode($generatedData['doctype']) . "&purpose=" . urlencode($generatedData['purpose']));
    exit;
}

// Get data from URL if available
if(isset($_GET['generated']) && $_GET['generated'] == 1){
    $generatedData = [
        'fullname' => $_GET['fullname'] ?? '',
        'doctype' => $_GET['doctype'] ?? '',
        'purpose' => $_GET['purpose'] ?? '',
    ];
}
?>


<style>

.doc-container{
    max-width:850px;
    margin:40px auto;
    background:#ffffff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.doc-container h2{
    text-align:center;
    margin-bottom:25px;
    color:#003366;
}


label{
    font-weight:600;
    display:block;
    margin-top:18px;
    color:#444;
}

input, select{
    width:100%;
    padding:12px;
    margin-top:6px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
}

input:focus, select:focus{
    outline:none;
    border-color:#0066cc;
    box-shadow:0 0 5px rgba(0,102,204,0.3);
}


.btn{
    margin-top:22px;
    padding:12px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    font-size:15px;
}

.btn-generate{
    background:#0066cc;
    color:#fff;
}

.btn-generate:hover{
    background:#004c99;
}

.btn-print{
    background:#28a745;
    color:#fff;
    margin-top:30px;
}

.btn-print:hover{
    background:#1e7e34;
}


#printArea{
    margin-top:50px;
    padding:40px;
    border:1px solid #000;
}


@media print{
    body *{
        visibility:hidden;
    }
    #printArea, #printArea *{
        visibility:visible;
    }
    #printArea{
        position:absolute;
        left:0;
        top:0;
        width:100%;
        border:none;
    }
}
</style>

<div class="doc-container">

<h2>Barangay Documents Generator</h2>

<form method="post">
    <label>Resident Full Name</label>
    <input type="text" name="fullname" required>

    <label>Type of Certificate</label>
    <select name="doctype" required>
        <option value="">Select document</option>
        <option value="Barangay Clearance">Barangay Clearance</option>
        <option value="Barangay Certificate">Barangay Certificate</option>
        <option value="Certificate of Residency">Certificate of Residency</option>
        <option value="Certificate of Indigency">Certificate of Indigency</option>
    </select>

    <label>Purpose</label>
    <input type="text" name="purpose" required>

    <button type="submit" name="generate" class="btn btn-generate">
        Generate Certificate
    </button>
</form>

<?php if($generatedData): ?>
<div id="printArea">

    <h3 style="text-align:center; margin-bottom:5px;">
        REPUBLIC OF THE PHILIPPINES
    </h3>
    <p style="text-align:center; margin-top:0;">
        Province of __________<br>
        Municipality of ________<br>
        <strong>BARANGAY _________</strong>
    </p>

    <hr>

    <h2 style="text-align:center; margin-top:30px; letter-spacing:1px;">
        <?php echo strtoupper($generatedData['doctype']); ?>
    </h2>

    <p style="margin-top:35px; line-height:1.8; text-align:justify;">
        This is to certify that <strong><?php echo $generatedData['fullname']; ?></strong>
        is a bona fide resident of Barangay ___________, Municipality of _______, Province of _________.
    </p>

    <p style="line-height:1.8; text-align:justify;">
        This <strong><?php echo $generatedData['doctype']; ?></strong> is issued upon request of the
        above-named person for the purpose of <strong><?php echo $generatedData['purpose']; ?></strong>.
    </p>

    <p style="margin-top:35px;">
        Issued this <strong><?php echo date("jS"); ?></strong> day of
        <strong><?php echo date("F, Y"); ?></strong> at Barangay Malilico.
    </p>

    <br><br><br>

    <p>
        ___________________________<br>
        <strong>Barangay Captain</strong>
    </p>

    <button onclick="window.print()" class="btn btn-print">
        Print Certificate
    </button>

</div>
<?php endif; ?>


</div>
<hr>
<?php include "./include/footer.php"; ?>
