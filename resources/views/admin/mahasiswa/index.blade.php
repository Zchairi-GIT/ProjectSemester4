@extends('layouts.admin') 

@section('content')

    <div class="min-height-200px">
                    <div class="page-header">
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="title">
                                    <h4>DataTable</h4>
                                </div>
                                <nav aria-label="breadcrumb" role="navigation">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Data Mahasiswa</li>
                                    </ol>
                                </nav>
                            </div>
                            <div class="col-md-6 col-sm-12 text-right">
                                <div class="dropdown">
                                    <a class="btn btn-primary" href="{{url('/admin/mahasiswa/create')}}">
                                        Tambah Data Mahasiswa
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Export Datatable start -->
                    <div class="card-box mb-30">
                        <div class="pd-20">
                            <h4 class="text-blue h4">Data Mahasiswa</h4>
                        </div>

                        <div class="pb-20">
                            <table class="table hover multiple-select-row data-table-export nowrap">
                                <thead>
                                    <tr>
                                        <th class="table-plus datatable-nosort">No</th>
                                        <th>Gambar</th>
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
                                    <td class="table-plus">{{ $index + 1 }}</td>
                                    {{-- FOTO --}}
                                    <td>
                                        @if($data->foto)
                                                <img src="{{ asset('storage/' . $data->foto) }}"
                                                    alt="Foto Mahasiswa"
                                                    width="60"
                                                    height="60"
                                                    style="object-fit: cover; border-radius: 30%;">
                                                @else
                                                <span class="text-danger">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{$data->nim}}</td>
                                    <td>{{$data->nama_lengkap}}</td>
                                    <td>{{$data->jenis_kelamin}}</td>
                                    <td>{{ $data->relasiJurusan->nama_jurusan ?? '-' }}</td>
                                    <td>{{ $data->relasiProdi->nama_prodi ?? '-' }}</td>
                                    <td>
                                        <button
type="button"
class="btn btn-info btn-sm"
data-toggle="modal"
data-target="#detailModal"
onclick="tampilDetail('{{ $data->id }}')">

<i class="fa fa-eye"></i>

</button>
                                        <a href="{{ route('mahasiswa.edit', $data->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('mahasiswa.destroy', $data->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')"
                                        title="Hapus">
                                        <i class="fa fa-trash"></i>
                                        </button>
                                        </form>
                                    </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Export Datatable End -->

    </div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail Mahasiswa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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

@push('scripts')
<script>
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

    fetch('/admin/mahasiswa/' + id)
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
@endpush
@endsection