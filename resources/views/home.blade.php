@extends('layouts.bootstrap')

@section('title', 'Beranda')

@section('content')
    <section class="text-center py-5 mb-4 bg-primary text-white rounded-3">
        <h1 class="display-5 fw-bold">Kelola Tugasmu dengan Mudah</h1>
        <p class="lead">Catat, atur, dan selesaikan tugas tanpa ribet.</p>
        <a href="{{ route('tasks.index') }}" class="btn btn-light btn-lg">Lihat Tugas</a>
    </section>

    <div class="row g-4">
        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Catat Tugas Aku!</h5>
                    <p class="card-text">Tambahkan tugas lengkap dengan tenggat waktu.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pantau Status</h5>
                    <p class="card-text">Tandai tugas sebagai belum, dikerjakan, atau selesai.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Aman dan Pribadi</h5>
                    <p class="card-text">Setiap pengguna hanya melihat tugasnya sendiri.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
