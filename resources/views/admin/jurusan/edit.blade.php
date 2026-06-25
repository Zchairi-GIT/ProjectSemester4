@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit Jurusan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('jurusan.index') }}">Data Jurusan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Jurusan</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <div class="dropdown">
                    <a class="btn btn-secondary" href="{{ route('jurusan.index') }}">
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
                <h4 class="text-blue h4">FORM EDIT JURUSAN</h4>
                <p class="mb-30">Edit data jurusan dibawah ini</p>
            </div>
        </div>

        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nama Jurusan</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Masukkan Nama Jurusan" name="nama_jurusan"
                           value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                </div>
            </div>

        </form>

    </div>
</div>
@endsection