<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    public const DATA_FIELDS = [
        'name'                  => 'Nama',
        'number_identity'       => 'NIP / NIS',
        'email'                 => 'Email',
        'phone'                 => 'No. HP',
        'address'               => 'Alamat',
        'gender'                => 'Jenis Kelamin',
    ];

    protected $fillable = [
         'user_id', 'type', 'option', 'date', 'time', 'latitude', 'longitude',
        'reason', 'attachment', 'payload', 'status',
        'reviewed_by', 'reviewed_at', 'review_note', 'seen_at',
    ];

    protected $casts = [
        'date'        => 'date',
        'payload'     => 'array',
        'reviewed_at' => 'datetime',
        'seen_at'     => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function title(): string
    {
        $options = [
            'sick' => 'sakit', 'errand' => 'keperluan',
            'half_day_start' => 'setengah hari awal', 'half_day_end' => 'setengah hari akhir',
            'full_day' => 'satu hari', 'start' => 'waktu awal', 'end' => 'waktu akhir',
        ];
        $opt = $options[$this->option] ?? '';

        return match ($this->type) {
            'wfh'           => 'WFH · '.$opt,
            'leave'         => 'Izin '.$opt,
            'official_duty' => 'Dinas luar · '.$opt,
            'early_leave'   => 'Pulang cepat',
            'data_change'   => 'Ubah '.mb_strtolower(self::DATA_FIELDS[$this->option] ?? 'data'),
            default         => 'Pengajuan',
        };
    }

    public function detailLines(): array
    {
        $lines = [];

        if ($this->type === 'data_change') {
            $lines[] = 'Nilai baru: '.($this->payload['new'] ?? '-');
        } else {
            $lines[] = 'Tanggal: '.$this->date->translatedFormat('d F Y');

            if ($this->time) {
                $lines[] = 'Jam: '.substr($this->time, 0, 5);
            }

            if ($this->type === 'wfh' && $this->latitude) {
                $lines[] = 'Lokasi: '.round((float) $this->latitude, 5).', '.round((float) $this->longitude, 5);
            }
        }

        if ($this->reason) {
            $lines[] = 'Keterangan: '.$this->reason;
        }

        return $lines;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'approved' => 'Disetujui'.($this->reviewer ? ' oleh '.$this->reviewer->name : ''),
            'rejected' => 'Ditolak'.($this->review_note ? ': '.$this->review_note : ''),
            default    => 'Menunggu verifikasi',
        };
    }

    public function attachmentUrl(): ?string
    {
        return $this->attachment ? Storage::disk('public')->url($this->attachment) : null;
    }

    // nilai hari untuk laporan (setengah hari = 0,5)
    public function dayValue(): float
    {
        if (in_array($this->option, ['half_day_start', 'half_day_end'], true)) {
            return 0.5;
        }

        if ($this->type === 'official_duty' && in_array($this->option, ['start', 'end'], true)) {
            return 0.5;
        }

        return 1.0;
    }

    public function approve(User $by): void
    {
        DB::transaction(function () use ($by) {
            if ($this->type === 'data_change') {
                $this->applyDataChange();
            }

            $this->update([
                'status'      => 'approved',
                'reviewed_by' => $by->id,
                'reviewed_at' => now(),
                'review_note' => null,
            ]);
        });
    }

    public function reject(User $by, ?string $note = null): void
    {
        $this->update([
            'status'      => 'rejected',
            'reviewed_by' => $by->id,
            'reviewed_at' => now(),
            'review_note' => $note,
        ]);
    }

    protected function applyDataChange(): void
    {
        $field = $this->payload['field'] ?? $this->option;
        $value = $this->payload['new'] ?? null;

        if (! array_key_exists($field, self::DATA_FIELDS) || $value === null) {
            throw new \RuntimeException('Data perubahan tidak valid.');
        }

        if (in_array($field, ['email', 'number_identity'], true)
            && User::where($field, $value)->where('id', '!=', $this->user_id)->exists()) {
            throw new \RuntimeException('Nilai baru sudah dipakai pengguna lain.');
        }

        $this->user->update([$field => $value]);
    }
}
