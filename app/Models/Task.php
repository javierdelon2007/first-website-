<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** Daftar status yang valid: kunci => label tampilan */
    public const STATUSES = [
        'todo'  => 'Belum',
        'doing' => 'Dikerjakan',
        'done'  => 'Selesai',
    ];

    /** Kolom yang boleh diisi massal (perlindungan mass assignment) */
    protected $fillable = ['title', 'description', 'status', 'due_date'];

    protected $casts = [
        'due_date' => 'date',
    ];

    // Accessor: dipakai di view sebagai $task->status_label
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // Accessor: dipakai di view sebagai $task->status_color
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'todo'  => 'secondary',
            'doing' => 'warning text-dark',
            'done'  => 'success',
            default => 'light text-dark',
        };
    }

}
