<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    public const PRIORITIES = ['Faible', 'Moyenne', 'Élevée'];
    public const STATUSES = ['À faire', 'En cours', 'Terminée'];

    protected $table = 'tasks';
    protected $primaryKey = 'id_task';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'creation_date',
        'due_date',
        'priority',
        'status',
    ];

    /**
     * Getters for compatibility with TP 1 syntax if used.
     */
    public function getId(): ?int
    {
        return $this->id_task;
    }

    public function getTitle(): string
    {
        return (string) $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCreationDate(): string
    {
        return (string) $this->creation_date;
    }

    public function getDueDate(): ?string
    {
        return $this->due_date;
    }

    public function getPriority(): string
    {
        return (string) $this->priority;
    }

    public function getStatus(): string
    {
        return (string) $this->status;
    }
}
