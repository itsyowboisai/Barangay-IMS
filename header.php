<style>
:root{
  --blue:#0066cc;
  --dark:#2f2f2f;
  --bg:#f4f7fb;
  --border:#d9e1ec;
  --card-bg:#fff;
  --hover-shadow:0 8px 20px rgba(0,0,0,0.1);
}

*{
  box-sizing:border-box;
}

body{
  margin:0;
  font-family:Arial;
  font-style:bold;
  background:var(--bg);
}

.app{
  display:flex;
  min-height:100vh;
}

.sidebar{
  width:240px;
  background:#0057D9;
  color:white;
  padding:25px 15px;
  border-right:3px solid rgba(28, 147, 221, 0.2);
  display:flex;
  flex-direction:column;
  transition:all 0.3s;
}
.sidebar h2{
  color:white;
  margin-bottom:25px;
  font-size:18px;
  text-align:center;
  line-height:1.4;
}
.sidebar a{
  display:flex;
  align-items:center;
  padding:12px 15px;
  margin-bottom:10px;
  color:white;
  text-decoration:none;
  border-radius:8px;
  font-size:15px;
  font-weight:500;
  transition:0.3s;
  font-style:Arial;
  border:solid;
}
.sidebar a:hover{
  background:linear-gradient(90deg,#0052a3,#003b80);
  transform: translateX(3px);
}
.sidebar a.active{
  background:#4DA6FF;
  font-weight:bold;
  border-left:4px solid;
}


.main{
  flex:1;
  padding:30px 40px;
}


.card{
  background:var(--card-bg);
  padding:25px;
  border-radius:12px;
  box-shadow:0 4px 12px rgba(0,0,0,0.08);
  margin-bottom:25px;
  transition:0.3s;
}
.card:hover{
  transform: translateY(-5px);
  box-shadow:var(--hover-shadow);
}
.card h3{
  margin:0;
  font-size:18px;
  color:var(--blue);
}
.card p{
  font-size:14px;
  color:var(--dark);
  margin-top:8px;
}


.table-wrapper{
  overflow-x:auto;
  border-radius:10px;
  background:#fff;
  padding:15px;
  box-shadow:0 4px 12px rgba(0,0,0,0.05);
}
table{
  width:100%;
  border-collapse:collapse;
}
th, td{
  padding:14px 12px;
  text-align:left;
  border-bottom:1px solid #e2e8f0;
}
th{
  background:var(--blue);
  color:#fff;
  position:sticky;
  top:0;
  z-index:1;
}
tr:hover{
  background:#f1f5fb;
}

.btn {
  display: inline-block;
  padding: 8px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  border: 2px solid transparent; 
  transition: 0.3s;
}

@media(max-width:768px){
  .sidebar{
    width:60px;
    padding:15px 5px;
  }
  .sidebar a{
    justify-content:center;
    font-size:0;
    padding:10px 0;
  }
  .sidebar a::before{
    font-size:18px;
  }

</style>


</head>

<body>
<div class="app">


<div class="sidebar">
  <h2>Barangay Information Management System</h2>
  
  <a href="index.php">🏠 Homepage</a>
  <a href="residents.php">➕Residents Records</a>
  <a href="documents.php">📋 Barangay Documents</a>
  <a href="officials.php">👥 Barangay Officials</a>
</div>


<div class="main">
