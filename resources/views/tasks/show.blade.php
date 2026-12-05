@extends('layouts.bootstrap')

@section('title', $task->title)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h1 class="h3">{{ $task->title }}</h1>
                        <span class="badge bg-{{ $task->status_color }}">{{ $task->status_label }}</span>
                    </div>

                    <p class="text-muted mb-1">
                        Tenggat: {{ $task->due_date?->format('d M Y') ?? '-' }}
                    </p>
                    <p class="text-muted small">
                        Dibuat {{ $task->created_at?->diffForHumans() ?? '-' }}
                    </p>

                    <hr>
                    <p>{{ $task->description ?: 'Tidak ada deskripsi.' }}</p>

                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </div>
@endsection
