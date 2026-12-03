<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientSpeak extends Model
{
    protected $fillable = [
        'title',
        'video_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $url = trim((string) $this->video_path);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~i', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return null;
    }
}
