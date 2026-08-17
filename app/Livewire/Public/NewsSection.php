<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\News;

class NewsSection extends Component
{
    public function render()
    {
        return view('livewire.public.news-section', [
            // Fetching latest 4 items for a clean 2x2 grid on desktop
            'newsItems' => News::latest()->take(4)->get()
        ]);
    }
}