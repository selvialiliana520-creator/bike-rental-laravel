<!DOCTYPE html>
<html>

<head>
    <title>Bike Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6ff;
        }

        .hero{
            background:white;
            padding:50px;
            border-radius:30px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .bike-card{
            transition:0.4s;
            border:none;
            border-radius:20px;
        }

        .bike-card:hover{
            transform:translateY(-10px);
        }

        .bike-img{
            height:180px;
            object-fit:cover;
        }

        .stats{
            border:none;
            border-radius:20px;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">

<div class="container">

<a class="navbar-brand fw-bold text-primary">

🚲 Bike Rental

</a>

<a href="/list" class="btn btn-primary">

Lihat Sepeda

</a>

</div>

</nav>


<div class="container mt-5">

<div class="hero">

<div class="row align-items-center">

<div class="col-md-6">

<h1 class="fw-bold display-4">

Dashboard <br>

<span class="text-primary">

Penyewaan Sepeda Ci/CD

</span>

</h1>

<p class="text-secondary mt-4">

Temukan berbagai pilihan sepeda terbaik
dengan harga terjangkau.

</p>

<a href="/list"
class="btn btn-primary btn-lg">

🚲 Lihat Sepeda

</a>

</div>

<div class="col-md-6">

<img src="https://images.unsplash.com/photo-1541625602330-2277a4c46182?w=800"
width="100%"
style="border-radius:30px">

</div>

</div>

</div>


<div class="row mt-5">

<div class="col-md-4">

<div class="card stats shadow p-4">

<h5>Total Sepeda</h5>

<h1 class="text-primary">
12
</h1>

</div>

</div>

<div class="col-md-4">

<div class="card stats shadow p-4">

<h5>Tersedia</h5>

<h1 class="text-success">

8

</h1>

</div>

</div>

<div class="col-md-4">

<div class="card stats shadow p-4">

<h5>Disewa</h5>

<h1 class="text-danger">

4

</h1>

</div>

</div>

</div>


<h2 class="mt-5 mb-4 text-center">

Rekomendasi Sepeda

</h2>

<div class="row">

<div class="col-md-4">

<div class="card bike-card shadow">

<img src="https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?w=500"
class="card-img-top bike-img">

<div class="card-body">

<h4>Polygon MTB</h4>

<h5 class="text-primary">

Rp25.000/hari

</h5>

<span class="badge bg-success">

Tersedia

</span>

</div>

</div>

</div>


<div class="col-md-4">

<div class="card bike-card shadow">

<img src="https://images.unsplash.com/photo-1511994298241-608e28f14fde?w=500"
class="card-img-top bike-img">

<div class="card-body">

<h4>BMX United</h4>

<h5 class="text-primary">

Rp20.000/hari

</h5>

<span class="badge bg-danger">

Disewa

</span>

</div>

</div>

</div>


<div class="col-md-4">

<div class="card bike-card shadow">

<img src="https://images.unsplash.com/photo-1559348349-86f1f65817fe?w=500"
class="card-img-top bike-img">

<div class="card-body">

<h4>Pacific Lipat</h4>

<h5 class="text-primary">

Rp30.000/hari

</h5>

<span class="badge bg-success">

Tersedia

</span>

</div>

</div>

</div>

</div>

</div>

</body>

</html>