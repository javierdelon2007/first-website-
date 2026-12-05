@extends('layouts.bootstrap')

@section('title', 'Edit Tugas')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h3 mb-3">Edit Tugas</h1>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('tasks._form')

                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
