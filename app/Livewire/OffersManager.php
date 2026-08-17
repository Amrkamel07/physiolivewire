<?php

namespace App\Livewire;

use App\Models\Offer;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OffersManager extends Component
{
    use WithFileUploads;

    public $title_ar, $title_en, $description_ar, $description_en, $price, $discount_price, $image, $offerId;
    public $showForm = false;

    // We removed the complex modal properties to use a simpler method first
    
    public function store()
    {
        $this->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'description_ar' => 'required',
            'price' => 'nullable|numeric',
            'discount_price' => 'nullable|numeric',
            'image' => 'nullable|image|max:2048', 
        ]);

        $imagePath = is_string($this->image) ? $this->image : null;

        if ($this->image && !is_string($this->image)) {
            if ($this->offerId) {
                $oldOffer = Offer::find($this->offerId);
                if ($oldOffer && $oldOffer->image) {
                    Storage::disk('public')->delete($oldOffer->image);
                }
            }
            $imagePath = $this->image->store('offers', 'public');
        }

        Offer::updateOrCreate(['Id' => $this->offerId],
        [
            'title_ar'        => $this->title_ar,
            'title_en'        => $this->title_en,
            'description_ar'  => $this->description_ar,
            'description_en'  => $this->description_en,
            'price'           => $this->price,
            'discount_price'  => $this->discount_price,
            'image'           => $imagePath ?? $this->image,
        ]);
//////////        if ($this->offerId) {
//////////    // 1. حالة التعديل: ابحث عن العرض الموجود وحدث بياناته
//////////    Offer::find($this->offerId)->update([
//////////        'title_ar'        => $this->title_ar,
//////////        'title_en'        => $this->title_en,
//////////        'description_ar'  => $this->description_ar,
//////////        'description_en'  => $this->description_en,
//////////        'price'           => $this->price,
//////////        'discount_price'  => $this->discount_price,
//////////        'image'           => $imagePath ?? $this->image,
//////////    ]);
//////////} else {
//////////    // 2. حالة الإضافة: أنشئ سجل جديد تماماً في قاعدة البيانات
//////////    Offer::create([
//////////        'title_ar'        => $this->title_ar,
//////////        'title_en'        => $this->title_en,
//////////        'description_ar'  => $this->description_ar,
//////////        'description_en'  => $this->description_en,
//////////        'price'           => $this->price,
//////////        'discount_price'  => $this->discount_price,
//////////        'image'           => $imagePath ?? $this->image,
//////////    ]);
//////////}
        $this->reset();
        $this->showForm = false;
    }

    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        $this->offerId = $id;
        $this->title_ar = $offer->title_ar;
        $this->title_en = $offer->title_en;
        $this->description_ar = $offer->description_ar;
        $this->description_en = $offer->description_en;
        $this->price = $offer->price;
        $this->discount_price = $offer->discount_price;
        $this->image = $offer->image;
        $this->showForm = true;
    }

    public function delete($id)
    {
        $offer = Offer::find($id);
        if ($offer) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $offer->delete();
        }
    }

    public function render()
    {
        return view('livewire.offers-manager', [
            'offers' => Offer::latest()->paginate(5),
        ])->layout('layouts.app');
    }
}
