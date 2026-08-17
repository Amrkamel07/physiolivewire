<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'video_url',
        'type', // 'youtube' or 'facebook'
    ];


    /**
     * Helper to get a clean embed URL.
     * This is useful if you accidentally save a standard link instead of an embed link.
     */
    public function getEmbedUrlAttribute()
    {
        if ($this->type === 'youtube') {
            // Converts standard watch?v= links to /embed/ links
            if (str_contains($this->url, 'watch?v=')) {
                return str_replace('watch?v=', 'embed/', $this->url);
            }
            return $this->url;
        }

        if ($this->type === 'facebook') {
            // Facebook URLs need to be encoded for the iframe src
            return "https://www.facebook.com/plugins/video.php?href=" . urlencode($this->url) . "&show_text=0";
        }

        return $this->url;
    }
}