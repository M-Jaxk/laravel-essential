<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $priority
 * @property int|null $project_id
 * @property int|null $user_id
 * @property string $title
 * @property string|null $description
 * @property bool $completed
 */
final class Todo extends Model
{
    /**
     * @var array<string,bool>
     */
    protected $attributes = [
        'completed' => false,
    ];

    protected $fillable = [
        'completed',
        'description',
        'priority',
        'project_id',
        'title',
        'user_id',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(related: User::class);
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
            'priority' => 'integer',
        ];
    }
}
