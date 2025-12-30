<?php

namespace Modules\Printer\Models;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\Branch\Traits\HasBranch;
use Modules\Printer\Enum\PrintJobStatus;
use Modules\Support\Eloquent\Model;

/**
 * @property string $id
 * @property array $printer_config
 * @property string $rendered_bytes
 * @property PrintJobStatus $status
 * @property string|null $error_message
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class PrintJob extends Model
{
    use HasBranch;

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;
    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'id',
        'printer_config',
        'rendered_bytes',
        'status',
        'error_message',
        'completed_at',
        self::BRANCH_COLUMN_NAME,
    ];

    /**
     * Boot the model and handle stock adjustments on create, update, and delete.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::creating(function (PrintJob $job) {
            $job->id = (string)Str::uuid();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PrintJobStatus::class,
            'printer_config' => "array",
            'completed_at' => "datetime",
        ];
    }
}
