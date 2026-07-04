<!DOCTYPE html>
<html>
<head>

<title>Detail Sepeda</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef2ff;
}

img{
height:400px;
object-fit:cover;
border-radius:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card border-0 shadow-lg rounded-4 p-4">

<div class="row">

<div class="col-md-6">

<img src="{{$sepeda['gambar']}}" width="100%">

</div>

<div class="col-md-6">

<h1 class="fw-bold">

{{$sepeda['nama']}}

</h1>

<h2 class="text-primary">

{{$sepeda['harga']}}

</h2>

<br>

<p>

Status :

@if($sepeda['status']=="Tersedia")

<span class="badge bg-success">

Tersedia

</span>

@else

<span class="badge bg-danger">

Disewa

</span>

@endif

</p>

<br>

<a href="/" class="btn btn-dark">

🏠 Kembali ke Dashboard

</a>

</div>

</div>

</div>

</div>

</body>
</html>