<!DOCTYPE html>
<html lang="en">
<head>
  <title>Sumber Makmur</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"> </script>
</head>
<body>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Sumber Makmur</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav">
        <li class="nav-item">
          <button class="nav-link" id="dashboard">Dashboard</button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="supplier">Supplier</button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="produk">Produk</button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="penjualan">Penjualan</button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="pembelian">Pembelian</button>
        </li>  
        
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-3">
    <div id="isi">
    </div>
 
</div>
<script>
$(document).ready(function(){
    $("#isi").load("dashboard.php");
    
    $("#dashboard").click(function(){
        $("#isi").load("dashboard.php");
    });

    // Routing baru untuk Produk
    $("#produk").click(function(){
        $("#isi").load("produk.php"); 
    });

    $("#supplier").click(function(){ 
      $("#isi").load("supplier.php"); });

    $("#penjualan").click(function(){
        $("#isi").load("penjualan.php");
    });

    $("#pembelian").click(function(){
        $("#isi").load("pembelian.php");
    });
});
</script>   
</body>
</html>


