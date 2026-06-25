<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Mahasiswa</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Portal Mahasiswa</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item active">
          <a class="nav-link" href="{{ route('home') }}">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-success text-white px-3" href="{{ route('login') }}">Login Admin</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h2>Akses Publik Tanpa Login</h2>
            <h4>Dashboard Informasi Mahasiswa</h4>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tabelMahasiswa" class="table table-striped table-bordered w-100">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Jurusan</th>
                            <th>Prodi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($data->foto)
                                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto" width="60" height="60" style="object-fit: cover; border-radius: 10px;">
                                @else
                                    <span class="text-danger">No Image</span>
                                @endif
                            </td>
                            <td>{{ $data->nim }}</td>
                            <td>{{ $data->nama_lengkap }}</td>
                            <td>{{ $data->jenis_kelamin }}</td>
                            <td>{{ $data->relasiJurusan->nama_jurusan ?? '-' }}</td>
                            <td>{{ $data->relasiProdi->nama_prodi ?? '-' }}</td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#detailModal" onclick="tampilDetail('{{ $data->id }}')">
                                    <i class="fa fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="detailModalLabel">Detail Mahasiswa</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <img id="detailFoto" src="" alt="Foto" width="150" height="150" style="object-fit:cover; border-radius:10px; margin-bottom:15px;">
        <table class="table table-bordered text-left">
            <tr><th>NIM</th><td id="detailNim"></td></tr>
            <tr><th>Nama Lengkap</th><td id="detailNama"></td></tr>
            <tr><th>Jenis Kelamin</th><td id="detailJK"></td></tr>
            <tr><th>Tempat Lahir</th><td id="detailTempat"></td></tr>
            <tr><th>Tanggal Lahir</th><td id="detailTgl"></td></tr>
            <tr><th>Alamat</th><td id="detailAlamat"></td></tr>
            <tr><th>Email</th><td id="detailEmail"></td></tr>
            <tr><th>No HP</th><td id="detailHp"></td></tr>
            <tr><th>Jurusan</th><td id="detailJurusan"></td></tr>
            <tr><th>Prodi</th><td id="detailProdi"></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelMahasiswa').DataTable();
});

function tampilDetail(id) {
    $('#detailNim').text('Loading...');
    $('#detailNama').text('Loading...');
    $('#detailJK').text('Loading...');
    $('#detailTempat').text('Loading...');
    $('#detailTgl').text('Loading...');
    $('#detailAlamat').text('Loading...');
    $('#detailEmail').text('Loading...');
    $('#detailHp').text('Loading...');
    $('#detailJurusan').text('Loading...');
    $('#detailProdi').text('Loading...');
    $('#detailFoto').attr('src', 'https://via.placeholder.com/150?text=Loading...');

    fetch('/mahasiswa/' + id)
        .then(response => response.json())
        .then(data => {
            $('#detailNim').text(data.nim);
            $('#detailNama').text(data.nama_lengkap);
            $('#detailJK').text(data.jenis_kelamin);
            $('#detailTempat').text(data.tempat_lahir);
            $('#detailTgl').text(data.tgl_lahir);
            $('#detailAlamat').text(data.alamat);
            $('#detailEmail').text(data.email);
            $('#detailHp').text(data.no_hp);
            $('#detailJurusan').text(data.relasi_jurusan ? data.relasi_jurusan.nama_jurusan : '-');
            $('#detailProdi').text(data.relasi_prodi ? data.relasi_prodi.nama_prodi : '-');
            
            if(data.foto) {
                $('#detailFoto').attr('src', '/storage/' + data.foto);
            } else {
                $('#detailFoto').attr('src', 'https://via.placeholder.com/150?text=No+Image');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengambil data detail');
        });
}
</script>

</body>
</html>
