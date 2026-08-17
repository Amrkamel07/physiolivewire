<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\News;
use Illuminate\Support\Str;

class NewsManager extends Component
{
    public $title, $url, $type = 'youtube';

    public function save()
    {
        $this->validate([
            'title' => 'required|min:3',
            'url'   => 'required|url',
            'type'  => 'required'
        ]);

        $link = $this->url;

        if ($this->type === 'youtube') {
            $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
            if (preg_match($pattern, $link, $matches)) {
                $link = "https://www.youtube-nocookie.com/embed/" . $matches[1];
            }
        }

        News::create([
            'title'     => $this->title,
            'video_url' => $link,
            'type'      => $this->type,
        ]);

        $this->reset(['title', 'url']);
        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'تم الحفظ بنجاح']);
    }

    public function delete($id)
    {
        News::find($id)?->delete();
        $this->dispatch('show-toast', ['type' => 'error', 'message' => 'تم الحذف']);
    }

    public function render()
    {
        return view('livewire.news-manager', [
            'allNews' => News::latest()->get()
        ])->layout('layouts.app');
    }
}
