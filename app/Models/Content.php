<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Content extends Model
{
    use HasFactory;

    protected $appends = ['image_url'];

    protected $fillable = [
        'page_id',
        'titulo',
        'subtitulo',
        'texto',
        'imagem',
        'legenda_imagem',
        'rodape',
        'publicado',
    ];

    protected $casts = [
        'publicado' => 'boolean',
    ];

    /**
     * Relacionamento com Page
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * URL pública da imagem (para exibição no frontend)
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->imagem) {
            return null;
        }
        return Storage::url($this->imagem);
    }
}
