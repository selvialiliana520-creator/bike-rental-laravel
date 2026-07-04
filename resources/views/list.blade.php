<!DOCTYPE html>
<html>
<head>

<title>Daftar Sepeda</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef2ff;
}

.card:hover{
transform:translateY(-10px);
transition:0.4s;
}

img{
height:220px;
object-fit:cover;
}

</style>

</head>

<body>

<nav class="navbar bg-white shadow">

<div class="container">

<h3 class="fw-bold text-primary">
🚲 Bike Rental
</h3>

<a href="/" class="btn btn-primary">
Dashboard
</a>

</div>

</nav>

<div class="container mt-5">

<h1 class="text-center fw-bold mb-5">
Daftar Sepeda
</h1>

<div class="row">

@foreach($sepeda as $s)

<div class="col-md-4 mb-4">

<div class="card shadow border-0 rounded-4">

<img src="{{$s['gambar']}}" class="card-img-top">

<div class="card-body">

<h4>{{$s['nama']}}</h4>

<h5 class="text-primary">
{{$s['harga']}}
</h5>

@if($s['status']=="Tersedia")

<span class="badge bg-success">
Tersedia
</span>

@else

<span class="badge bg-danger">
Disewa
</span>

@endif

<br><br>

<a href="/detail/{{$s['id']}}" class="btn btn-primary w-100">

Lihat Detail

</a>

</div>

</div>

</div>

@endforeach

</div>

</div>

</body>
</html>