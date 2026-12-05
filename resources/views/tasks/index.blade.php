@extends('layouts.bootstrap')

@section('title', 'Daftar Tugas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Daftar Tugas</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Tambah Tugas</a>
    </div>

    {{-- Pencarian dan filter memakai method GET agar URL bisa dibagikan --}}
    <form action="{{ route('tasks.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari judul tugas..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\Task::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-outline-primary">Cari</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tenggat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $tasks->firstItem() + $loop->index }}</td>
                            <td>
                                <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-{{ $task->status_color }}">{{ $task->status_label }}</span>
                            </td>
                            <td>{{ $task->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>

                                {{-- Hapus harus lewat form + @method('DELETE'), bukan link biasa --}}
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada tugas ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $tasks->links() }}
    </div>
@endsection
