<?php
include 'koneksi.php';

$cari = $_GET['cari'] ?? '';
if($cari != ''){
    $data = mysqli_query($koneksi,
        "SELECT * FROM surat WHERE jenis_surat LIKE '%$cari%'");
} else {
    $data = mysqli_query($koneksi,"SELECT * FROM surat");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard | Ekspedisi Surat</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
body{margin:0;font-family:Arial}
.header{
    background:#3b8f63;
    color:#fff;
    text-align:center;
    padding:20px;
    font-size:28px;
    font-weight:bold;
}
.header a{
    color:white;
    text-decoration:none;
}
.header a:hover{
    color:#ffc107;
}
th{background:black;color:white;text-align:center}
td{text-align:center;background:#e5e5e5}
.team{
    background:#3b8f63;
    color:white;
    padding:30px;
    margin-top:40px;
    text-align:center
}
.circle{
    width:90px;height:90px;
    background:black;
    border-radius:50%;
    border:3px solid white;
    margin:auto
}
.footer{
    background:#8f8f8f;
    color:white;
    padding:30px 50px;
    display:grid;
    grid-template-columns: 1.5fr 1fr 1.5fr;
    gap:30px;
    font-size:14px;
}

.footer h5{
    font-weight:bold;
    margin-bottom:10px;
}

.footer ul{
    list-style:none;
    padding:0;
}

.footer ul li{
    margin-bottom:6px;
}

.footer-bottom{
    background:black;
    color:white;
    text-align:center;
    padding:10px;
    font-size:13px;
}
</style>
</head>

<body>

<div class="header d-flex justify-content-between align-items-center">
    <span>EKSPEDISI SURAT</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

<div class="container mt-4">

<div class="d-flex justify-content-between mb-2">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        Tambah Surat
    </button>

    <form method="GET" class="d-flex gap-2">
        <label class="mt-2">Cari Jenis Surat :</label>
        <input type="text" name="cari" class="form-control"
               value="<?= $cari ?>" placeholder="Jenis Surat">
        <button class="btn btn-secondary">Cari</button>
    </form>
</div>

<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>ID Pengirim</th>
    <th>ID Penerima</th>
    <th>Jenis Surat</th>
    <th>Deskripsi</th>
    <th>Tanggal Kirim</th>
    <th>Tanggal Diterima</th>
    <th>TTD</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['id_pengirim'] ?></td>
<td><?= $row['id_penerima'] ?></td>
<td><?= $row['jenis_surat'] ?></td>
<td><?= $row['deskripsi'] ?></td>
<td><?= $row['tanggal_kirim'] ?></td>

<td>
<?= $row['tanggal_diterima']
   ? $row['tanggal_diterima']
   : '<span class="badge bg-warning text-dark">Belum Diterima</span>' ?>
</td>

<td>
<?php if($row['ttd'] && file_exists($row['ttd'])): ?>
    <img src="<?= $row['ttd'] ?>" width="80">
<?php else: ?>
    <button class="btn btn-primary btn-sm"
     data-bs-toggle="modal"
     data-bs-target="#ttd<?= $row['id'] ?>">
     Tanda Tangan
    </button>
<?php endif; ?>
</td>

<td>
<?= $row['status']=='Sudah Ditandatangani'
 ? '<span class="badge bg-success">Terkonfirmasi</span>'
 : 'Pending' ?>
</td>

<td>
<a href="edit_surat.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_surat.php?id=<?= $row['id'] ?>"
   onclick="return confirm('Yakin hapus?')"
   class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>

<!-- MODAL TTD -->
<div class="modal fade" id="ttd<?= $row['id'] ?>">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Tanda Tangan Digital</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body text-center">
<canvas id="canvas<?= $row['id'] ?>" width="300" height="150"
 style="border:1px solid black"></canvas>
</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
<button class="btn btn-primary"
 onclick="simpanTTD(<?= $row['id'] ?>)">
 Simpan
</button>
</div>

</div>
</div>
</div>

<?php endwhile; ?>
</tbody>
</table>

<div class="text-end">
<span class="btn btn-secondary btn-sm">Sebelumnya</span>
<span class="btn btn-primary btn-sm">1</span>
<span class="btn btn-secondary btn-sm">Selanjutnya</span>
</div>

</div>

<!-- MODAL TAMBAH SURAT -->
<div class="modal fade" id="modalTambah">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<form action="simpan_surat.php" method="POST">

<div class="modal-header">
<h5 class="modal-title">Tambah Surat</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input name="id_pengirim" class="form-control mb-2" placeholder="No Badge Pengirim" required>
<input name="id_penerima" class="form-control mb-2" placeholder="No Badge Penerima" required>
<input name="jenis_surat" class="form-control mb-2" placeholder="Jenis Surat" required>
<textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>
<input type="date" name="tanggal_kirim" class="form-control" required>
</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
<button class="btn btn-primary">Simpan Surat</button>
</div>

</form>

</div>
</div>
</div>

<!-- TEAM -->
<div class="team">
<h3>All Team</h3>
<div class="d-flex justify-content-center gap-4 mt-3">
<?php for($i=1;$i<=6;$i++): ?>
<div>
<div class="circle"></div>
<p>Profil <?= $i ?></p>
</div>
<?php endfor; ?>
</div>
</div>

<!-- SCRIPT TTD -->
<script>
function simpanTTD(id){
 let c=document.getElementById('canvas'+id);
 fetch('simpan_ttd.php?id='+id,{
  method:'POST',
  body:c.toDataURL()
 }).then(()=>location.reload());
}

document.querySelectorAll("canvas").forEach(c=>{
 let ctx=c.getContext("2d"),d=false;
 c.onmousedown=()=>d=true;
 c.onmouseup=()=>{d=false;ctx.beginPath();}
 c.onmousemove=e=>{
  if(d){ctx.lineTo(e.offsetX,e.offsetY);ctx.stroke();}
 }
});
</script>
<!-- FOOTER -->
<div class="footer">

    <div>
        <h5>Ekspedisi Surat</h5>
        <p>
            Aplikasi pengelolaan surat yang dirancang untuk mempermudah
            mengatur status surat yang dikirim dengan tampilan terstruktur.
        </p>
    </div>

    <div>
        <h5>Navigasi</h5>
        <ul>
            <li>Home</li>
            <li>All Team</li>
        </ul>
    </div>

    <div>
        <h5>Kontak</h5>
        <ul>
            <li>🏠 Jl. Kampus Unimal Bukit Indah,<br>
                Blang Pulo, Kec. Muara Satu,<br>
                Kota Lhokseumawe, Aceh 24355
            </li>
            <li>✉️ info@ekspedisisurat.com</li>
            <li>📞 08xxxxxxxxxx</li>
        </ul>
    </div>

</div>

<div class="footer-bottom">
    © Ekspedisi Surat (Kelompok 05).
</div>
</body>
</html>
