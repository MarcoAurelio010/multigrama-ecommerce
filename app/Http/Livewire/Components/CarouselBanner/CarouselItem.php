<?php

namespace App\Http\Livewire\Components\CarouselBanner;

use Livewire\Component;

class CarouselItem extends Component
{
    /** @var Banner */
    public $banner;

    public function render()
    {
        return view('livewire.components.carousel-banner.carousel-item');
    }
}
