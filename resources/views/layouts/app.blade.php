<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f7fb;">

<!-- SIDEBAR -->
<div style="
width:220px;
height:100vh;
position:fixed;
top:0;
left:0;
background: linear-gradient(180deg,#0d6efd,#0b5ed7);
color:white;
padding:20px;
">

<h4>User Panel</h4>

<a href="/dashboard-user" 
   class="menu {{ request()->is('dashboard-user') ? 'active' : '' }}">
   Dashboard
</a>

<a href="/pengaduan" 
   class="menu {{ request()->is('pengaduan*') ? 'active' : '' }}">
   Buat Pengaduan
</a>

<a href="/cek-pengaduan" 
   class="menu {{ request()->is('cek-pengaduan*') ? 'active' : '' }}">
   Cek Pengaduan
</a>

<!--
    Logout harus menggunakan form POST, bukan link <a>. 
    Jika pakai <a href="/logout">Logout</a> akan error MethodNotAllowedHttpException.
    Contoh yang benar sudah seperti di bawah ini:
-->
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

</div>

<!-- TOPBAR -->
<div style="
position:fixed;
top:0;
left:220px;
right:0;
height:60px;
background: linear-gradient(90deg,#0d6efd,#0b5ed7);
color:white;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 20px;
z-index:1000;
">

<b>📊 Sistem Pengaduan</b>

<div>
<span id="jam"></span> | 👤 User
</div>

</div>

<!-- CONTENT -->
<div style="
margin-left:240px;
padding:80px 20px 20px 20px;
">

@yield('content')

</div>

<!-- STYLE -->
<style>
.menu {
display:block;
color:white;
text-decoration:none;
padding:10px;
border-radius:6px;
margin-bottom:10px;
}

.menu.active {
    background: white;
    color: #0d6efd;
    font-weight: bold;
    border-radius: 6px;
}

.menu:hover {
background: rgba(255,255,255,0.2);
}

/* TABEL */
.table {
background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.table thead {
background:#0d6efd;
color:white;
}
</style>

<!-- JAM -->
<script>
function updateJam(){
let now = new Date();
document.getElementById('jam').innerHTML = now.toLocaleTimeString();
}
setInterval(updateJam,1000);
updateJam();
</script>

</body>
</html>