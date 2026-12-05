<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /** GET /tasks : daftar + pencarian + filter + pagination */
    public function index(Request $request)
    {
        $tasks = Task::query()
            ->when($request->search, fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    /** GET /tasks/create : tampilkan form kosong */
    public function create()
    {
        return view('tasks.create');
    }

    /** POST /tasks : validasi lalu simpan */
    public function store(Request $request)
    {
        Task::create($this->validated($request));

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    /** GET /tasks/{task} : detail (route model binding: Laravel mencari Task otomatis) */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /** GET /tasks/{task}/edit : form berisi data lama */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /** PUT /tasks/{task} : validasi lalu perbarui */
    public function update(Request $request, Task $task)
    {
        $task->update($this->validated($request));

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /** DELETE /tasks/{task} : hapus */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Aturan validasi dipakai bersama oleh store() dan update(),
     * jadi cukup ditulis satu kali (prinsip DRY).
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', Rule::in(array_keys(Task::STATUSES))],
            'due_date'    => ['nullable', 'date'],
        ], [
            'title.required'  => 'Judul wajib diisi.',
            'title.max'       => 'Judul maksimal 255 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
            'due_date.date'   => 'Tenggat harus berupa tanggal yang valid.',
        ]);
    }
}
