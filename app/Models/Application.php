<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Application extends Model
{
    protected $guarded = [];

    protected $casts = [
        'status' => ApplicationStatus::class,
        'form_data' => 'array',
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $a) {
            $a->status ??= ApplicationStatus::Received;
            $a->reference ??= self::newReference();
            $a->submitted_at ??= now();
        });

        static::created(function (self $a) {
            $a->events()->create([
                'status' => $a->status->value,
                'note' => 'Application received',
                'is_public' => true,
            ]);
        });
    }

    public static function newReference(): string
    {
        do {
            $ref = 'CC-' . now()->format('y') . '-' . strtoupper(Str::random(6));
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public function user() { return $this->belongsTo(User::class); }
    public function service() { return $this->belongsTo(Service::class); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function documents() { return $this->hasMany(ApplicationDocument::class); }
    public function events() { return $this->hasMany(ApplicationEvent::class)->latest(); }
    public function messages() { return $this->hasMany(ApplicationMessage::class); }

    /** Timeline steps with done / current / todo state for the progress tracker. */
    public function progress(): array
    {
        $timeline = ApplicationStatus::timeline();
        $order = array_map(fn ($s) => $s->value, $timeline);
        $reached = $this->events->pluck('status')->push($this->status->value)
            ->filter(fn ($s) => in_array($s, $order, true))
            ->map(fn ($s) => array_search($s, $order, true));
        $index = $reached->max() ?? 0;
        $finished = $this->status === ApplicationStatus::Completed;

        return collect($timeline)->map(fn ($s, $i) => [
            'key' => $s->value,
            'label' => $s->label(),
            'state' => ($finished || $i < $index) ? 'done' : ($i === $index ? 'current' : 'todo'),
        ])->all();
    }

    /** Move the application forward and write a timeline entry. */
    public function changeStatus(ApplicationStatus $status, ?string $note = null, ?User $by = null, bool $public = true): void
    {
        $this->update([
            'status' => $status,
            'completed_at' => $status === ApplicationStatus::Completed ? now() : $this->completed_at,
        ]);

        $this->events()->create([
            'status' => $status->value,
            'note' => $note,
            'user_id' => $by?->id,
            'is_public' => $public,
        ]);
    }
}
