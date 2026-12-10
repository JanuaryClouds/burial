<?php

namespace App\Traits\Livewire\Address;

use App\Models\Address;
use App\Services\AddressService;
use App\Services\PsaClassificationPolicy;

trait HasOptions
{
    public array $regions = [];

    public array $provinces = [];

    public array $municipalities = [];

    public array $barangays = [];

    protected function includeSavedAddressOptions(Address $address): void
    {
        if (! app(PsaClassificationPolicy::class)->mock()) {
            return;
        }
        $selection = app(AddressService::class)->selection($address);
        foreach (['regionCode' => 'regions', 'provinceCode' => 'provinces', 'municipalityCode' => 'municipalities', 'barangayCode' => 'barangays'] as $field => $options) {
            if (filled($selection[$field]) && filled($selection[$field.'_display'])) {
                $this->{$options}[$selection[$field]] = $selection[$field.'_display'];
            }
        }
    }
}
