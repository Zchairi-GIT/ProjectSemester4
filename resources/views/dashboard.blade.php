@extends('layouts.admin')

@section('content')
<div class="card-box pd-20 height-100-p mb-30">
    <div class="row align-items-center">
        <div class="col-md-4">
            <img src="{{ asset('asset/vendors/images/banner-img.png') }}" alt="">
        </div>
        <div class="col-md-8">
            <h4 class="font-20 weight-500 mb-10 text-capitalize">
                Welcome back <div class="weight-600 font-30 text-blue">{{ Auth::user()->name }}</div>
            </h4>
            <p class="font-18 max-width-600">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Unde hic non repellendus debitis iure, doloremque assumenda.
                Autem modi, corrupti, nobis ea iure fugiat, veniam non quaerat mollitia animi error corporis.
            </p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div id="chart"></div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $jumlahMahasiswa }}</div>
                    <div class="weight-600 font-14">Total Mahasiswa</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div id="chart2"></div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $jumlahJurusan }}</div>
                    <div class="weight-600 font-14">Total Jurusan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div id="chart3"></div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $jumlahProdi }}</div>
                    <div class="weight-600 font-14">Total Prodi</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-30">
        <div class="card-box height-100-p pd-20">
            <h2 class="h4 mb-20">Grafik Jumlah Mahasiswa Per Jurusan</h2>
            <div id="mahasiswaChart"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    var mahasiswaOptions = {
        series: [{
            name: 'Mahasiswa',
            data: @json($totalMahasiswaPerJurusan)
        }],
        chart: {
            type: 'bar',
            height: 350
        },
        plotOptions: {
            bar: {
                borderRadius: 5,
                columnWidth: '45%'
            }
        },
        colors: ['#1e3c72'],
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: @json($labelJurusan)
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " Mahasiswa"
                }
            }
        }
    };

    var mChart = new ApexCharts(document.querySelector("#mahasiswaChart"), mahasiswaOptions);
    mChart.render();
</script>
@endpush
@endsection