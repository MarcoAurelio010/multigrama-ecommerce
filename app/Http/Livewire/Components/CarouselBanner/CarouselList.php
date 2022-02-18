<?php

namespace App\Http\Livewire\Components\CarouselBanner;

use App\Services\BannerService;
use Livewire\Component;

class CarouselList extends Component
{
    /** @var Collection */
    public $banners = [];

    public function render(BannerService $bannerService)
    {
        $this->banners = $bannerService->orderBy('ordem');
        return view('livewire.components.carousel-banner.carousel-list');
    }
}
