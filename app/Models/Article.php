<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'category', 'content', 'img', 'user_id'])]
class Article extends Model
{
    public const DEFAULT_IMAGE = '/media/default-article.svg';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * URL dell'immagine: quella caricata (nello storage) oppure quella predefinita in public/media.
     */
    public function imageUrl(): string
    {
        return str_starts_with($this->img, '/media/') ? $this->img : Storage::url($this->img);
    }

    /**
     * Cancella dal disco l'immagine caricata (non quella predefinita).
     */
    public function deleteImage(): void
    {
        if ($this->img && ! str_starts_with($this->img, '/media/')) {
            Storage::disk('public')->delete($this->img);
        }
    }
}
