@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
		<div class="page-header">
			<div class="row">
				<div class="col-md-6 col-sm-12">
					<div class="title">
						<h4>Form Input Data Prodi</h4>
					</div>
					<nav aria-label="breadcrumb" role="navigation">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
							<li class="breadcrumb-item active" aria-current="page">Form Input Data Prodi</li>
						</ol>
					</nav>
				</div>
				<div class="col-md-6 col-sm-12 text-right">
					<div class="dropdown">
						<a class="btn btn-primary dropdown-toggle" href="{{ url('/admin/prodi') }}">
                        	Kembali Ke Data Prodi
						</a>
						<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="#">Export List</a>
									<a class="dropdown-item" href="#">Policies</a>
									<a class="dropdown-item" href="#">View Assets</a>
						</div>
					</div>
				</div>
			</div>
		</div>
			<!-- Default Basic Forms Start -->
			<div class="pd-20 card-box mb-30">

			{{-- Notifikasi sukses --}}
			@if (session('succes'))
				<div class="alert alert-success">
					{{ session('success') }}

				</div>
			@endif

			 <!-- ERROR VALIDASI -->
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
							<h4 class="text-blue h4">Form Input Data Prodi</h4>
							<p class="mb-30">Input Data Pada Form Berikut</p>
						</div>
					</div>
					<form action="{{ route('prodi.store') }}" method="POST">
						@csrf
						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Nama Prodi</label>
							<div class="col-sm-12 col-md-10">
								<input  name="nama_prodi" class="form-control"  value="{{ old('nama_prodi') }}" placeholder="Masukkan Nama prodi " type="Text">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Jurusan</label>
							<div class="col-sm-12 col-md-10">
								<select name="jurusan" class="custom-select col-12">
									<option selected="">Pilih Jurusan</option>
									@foreach($jurusan as $item)
                                        <option value="{{ $item->id }}" {{old('jurusan_id') == $item->id ? 'selected' : ''}}>
                                            {{ $item->nama_jurusan}}
                                        </option>
                                    @endforeach
								</select>
							</div>
						</div>
						
						<button type="submit" class="btn btn-primary">
							Simpan Data
						</button>
					</form>
					<div class="collapse collapse-box" id="basic-form1" >
						<div class="code-box">
							<div class="clearfix">
								<a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left"  data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
								<a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y"  data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
							</div>
							<pre><code class="xml copy-pre" id="copy-pre">
							</code></pre>
						</div>
					</div>
			</div>
</div>
@endsection