@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Form Edit Data Mahasiswa</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form Edit Data Mahasiswa</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <div class="dropdown">
                    <a class="btn btn-secondary" href="{{url('/admin/mahasiswa')}}">
                        KEMBALI
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Default Basic Forms Start -->
    <div class="pd-20 card-box mb-30">

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}    
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">FORM EDIT DATA MAHASISWA</h4>
                <p class="mb-30">Edit data mahasiswa dibawah ini</p>
            </div>
        </div>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">NIM</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" 
                    type="text" 
                    placeholder="NIM" 
                    value="{{old ('nim', $mahasiswa->nim)}}" 
                    name="nim">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">NAMA LENGKAP</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" 
                    type="text" 
                    placeholder="Nama Mahasiswa" 
                    value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" 
                    name="nama_lengkap">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">JENIS KELAMIN</label>
                <div class="col-sm-12 col-md-10">
                    <select name="jenis_kelamin" class="custom-select col-12">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>LAKI-LAKI</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>PEREMPUAN</option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">TEMPAT LAHIR</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Tempat Lahir" value="{{old ('tempat_lahir', $mahasiswa->tempat_lahir)}}" name="tempat_lahir">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">TANGGAL LAHIR</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" placeholder="Pilih Tanggal Lahir" type="date" value="{{old ('tgl_lahir', $mahasiswa->tgl_lahir ? \Carbon\Carbon::parse($mahasiswa->tgl_lahir)->format('Y-m-d') : '')}}" name="tgl_lahir">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">ALAMAT</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" placeholder="Masukkan Alamat Lengkap" type="text" value="{{old ('alamat', $mahasiswa->alamat)}}" name="alamat">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">NO HP</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" placeholder="Masukkan Nomor HP" type="tel" value="{{old ('no_hp', $mahasiswa->no_hp)}}" name="no_hp">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Email</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" placeholder="Masukkan Email" type="email" value="{{old ('email', $mahasiswa->email)}}" name="email">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">JURUSAN</label>
                <div class="col-sm-12 col-md-10">
                    <select id="jurusan" name="jurusan_id" class="form-control">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}" {{ old('jurusan_id', $mahasiswa->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">PRODI</label>
                <div class="col-sm-12 col-md-10">
                    <select id="prodi" name="prodi_id" class="form-control">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($prodi as $p)
                            <option value="{{ $p->id }}" {{ old('prodi_id', $mahasiswa->prodi_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group row">
					<label class="col-sm-12 col-md-2 col-form-label">Foto Mahasiswa</label>
					<div class="col-sm-12 col-md-10">

						 {{-- Preview Foto Lama --}}
                        @if($mahasiswa->foto)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $mahasiswa->foto) }}"
                                    alt="Foto Mahasiswa"
                                    width="120"
                                    height="120"
                                    style="object-fit: cover; border-radius: 10px; border:1px solid #ddd;">
                            </div>
                        @endif

                            {{-- Upload Foto Baru --}}
                        <input type="file"
                            name="foto"
                            class="form-control">
                        <small class="text-muted">
                            Upload foto baru jika ingin mengganti foto lama
                        </small>
					</div>
				</div>
            
            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                </div>
            </div>
            
        </form>
        
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#jurusan').on('change', function () {
        let id = $(this).val();
        let prodi = $('#prodi');
        
        prodi.empty();
        prodi.append('<option value="">-- Pilih Prodi --</option>');
        
        if(id) {
            prodi.append('<option value="">Loading...</option>');
            $.ajax({
                url: '/get-prodi/' + id,
                type: 'GET',
                success: function(data) {
                    prodi.empty();
                    prodi.append('<option value="">-- Pilih Prodi --</option>');
                    $.each(data, function(key, value) {
                        prodi.append('<option value="'+ value.id +'">'+ value.nama_prodi +'</option>');
                    });
                },
                error: function() {
                    alert('Gagal mengambil data prodi.');
                    prodi.empty();
                    prodi.append('<option value="">-- Pilih Prodi --</option>');
                }
            });
        }
    });
});
</script>
@endsection