<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use App\Livewire\AssetInformationLive;
use App\Models\Asset\AssetInformation;

class AssetInformationTable extends Component
{
    public $assets;
    public function mount()
    {
        $this->loadAssets();
    }

    public function loadAssets()
    {
        $this->assets = AssetInformation::orderBy('created_at', 'desc')->get();
    }
    public function render()
    {
        return view('livewire.asset.asset-information-table');
    }
}
