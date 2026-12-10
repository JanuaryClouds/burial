<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Beneficiary;
use App\Models\Client;
use App\Services\Auth\AccountAccess;
use Illuminate\Validation\ValidationException;

class AddressService
{
    public function index()
    {
        //
    }

    public function store(array $data, Client|Beneficiary $model): Address
    {
        app(AccountAccess::class)->assertWritable();
        $psa = app(PsaClassificationService::class);
        $geography = [];
        if (app(PsaClassificationPolicy::class)->mock()) {
            $previous = $model instanceof Client && $model->user_id === auth()->id()
                ? auth()->user()->clients()->where('uuid', '!=', $model->uuid)->whereHas('address')->latest('created_at')->first()?->address
                : null;
            $geography = $this->mockGeography($data, $previous);
        }

        $address = Address::create([
            'addressable_type' => get_class($model),
            'addressable_id' => $model->uuid,
            'region_code' => $psa->parseKey($data['regionCode'])['reg'],
            'region_name' => $data['regionCode_display'],
            'province_code' => $data['provinceCode'] ? $psa->parseKey($data['provinceCode'])['prv'] : null,
            'province_name' => $data['provinceCode_display'],
            'municipality_code' => $data['municipalityCode'] ? $psa->parseKey($data['municipalityCode'])['mun'] : null,
            'municipality_name' => $data['municipalityCode_display'],
            'barangay_code' => $psa->parseKey($data['barangayCode'])['bgy'],
            'barangay_name' => $data['barangayCode_display'],
            'house_number' => $data['houseNumber'],
            'street' => $data['street'],
            ...$geography,
        ]);

        return $address;
    }

    public function edit(string $uuid): Address
    {
        return Address::whereUuid($uuid)->firstOrFail();
    }

    public function update(Address $address, array $data): Address
    {
        app(AccountAccess::class)->assertWritable();
        $psa = app(PsaClassificationService::class);
        $geography = app(PsaClassificationPolicy::class)->mock() ? $this->mockGeography($data, $address) : [];

        $address->update([
            'region_code' => $psa->parseKey($data['regionCode'])['reg'],
            'region_name' => $data['regionCode_display'],
            'province_code' => $data['provinceCode'] ? $psa->parseKey($data['provinceCode'])['prv'] : null,
            'province_name' => $data['provinceCode_display'],
            'municipality_code' => $data['municipalityCode'] ? $psa->parseKey($data['municipalityCode'])['mun'] : null,
            'municipality_name' => $data['municipalityCode_display'],
            'barangay_code' => $psa->parseKey($data['barangayCode'])['bgy'],
            'barangay_name' => $data['barangayCode_display'],
            'house_number' => $data['houseNumber'],
            'street' => $data['street'],
            ...$geography,
        ]);

        return $address->fresh();
    }

    /** @return array<string, string|null> */
    public function selection(Address $address): array
    {
        $region = $address->region_code.':0:0:0';
        $province = $address->province_name ? $address->region_code.':'.($address->province_code ?? '0').':0:0' : null;
        $municipality = $address->municipality_name ? $address->region_code.':'.($address->province_code ?? '0').':'.($address->municipality_code ?? '0').':0' : null;

        return [
            'regionCode' => $region, 'regionCode_display' => $address->region_name,
            'provinceCode' => $province, 'provinceCode_display' => $address->province_name,
            'municipalityCode' => $municipality, 'municipalityCode_display' => $address->municipality_name,
            'barangayCode' => $address->region_code.':'.($address->province_code ?? '0').':'.($address->municipality_code ?? '0').':'.$address->barangay_code,
            'barangayCode_display' => $address->barangay_name,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string|null>
     */
    private function mockGeography(array $data, ?Address $existing): array
    {
        $psa = app(PsaClassificationService::class);
        if ($existing) {
            $selection = $this->selection($existing);
            $unchanged = true;
            foreach (['regionCode', 'provinceCode', 'municipalityCode', 'barangayCode'] as $field) {
                if (($data[$field] ?? null) !== $selection[$field]) {
                    $unchanged = false;
                }
            }
            if ($unchanged) {
                return $existing->only(['region_code', 'region_name', 'province_code', 'province_name', 'municipality_code', 'municipality_name', 'barangay_code', 'barangay_name']);
            }
        }

        $region = $data['regionCode'] ?? '';
        $province = $data['provinceCode'] ?? null;
        $municipality = $data['municipalityCode'] ?? null;
        $barangay = $data['barangayCode'] ?? '';
        $regions = $psa->getRegionOptions();
        $provinces = isset($regions[$region]) ? $psa->getProvinceOptions($region) : [];
        $municipalities = isset($regions[$region]) ? $psa->getMunicipalityOptions($region) : [];
        $parent = $municipality ?: $province;
        $validParent = (filled($province) !== filled($municipality))
            && ($province ? isset($provinces[$province]) : isset($municipalities[$municipality ?? '']));
        $barangays = $validParent ? $psa->getBarangayOptions($parent) : [];
        if (! isset($regions[$region], $barangays[$barangay])) {
            throw ValidationException::withMessages(['addressForm.barangayCode' => 'Select an address from the available Taguig or Pateros options.']);
        }
        $codes = $psa->parseKey($barangay);

        return [
            'region_code' => $codes['reg'], 'region_name' => $regions[$region],
            'province_code' => $codes['prv'], 'province_name' => $province ? $provinces[$province] : null,
            'municipality_code' => $codes['mun'], 'municipality_name' => $municipality ? $municipalities[$municipality] : null,
            'barangay_code' => $codes['bgy'], 'barangay_name' => $barangays[$barangay],
        ];
    }

    public function destroy(string $uuid)
    {
        app(AccountAccess::class)->assertWritable();
        //
    }
}
