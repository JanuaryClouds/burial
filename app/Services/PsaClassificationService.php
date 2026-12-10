<?php

namespace App\Services;

use App\Support\MockPsaClassificationData;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class PsaClassificationService
{
    public string $endpoint;

    public string $version;

    public string $apiKey;

    public function __construct()
    {
        $policy = app(PsaClassificationPolicy::class);
        $policy->assertAllowed();
        if ($policy->mock()) {
            $this->endpoint = $this->version = $this->apiKey = '';

            return;
        }

        if (! config('services.psa_classification.get')) {
            throw new \Exception('PSA Classification not enabled');
        }

        $this->endpoint = (string) config('services.psa_classification.endpoint');
        $this->version = (string) config('services.psa_classification.version');
        $this->apiKey = (string) config('services.psa_classification.api_key');
        if (! filter_var($this->endpoint, FILTER_VALIDATE_URL)
            || ! in_array(parse_url($this->endpoint, PHP_URL_SCHEME), ['http', 'https'], true)
            || trim($this->version) === '' || trim($this->apiKey) === '') {
            throw new \RuntimeException('PSA Classification requires a valid endpoint, version, and API key.');
        }
    }

    /**
     * Summary of parseKey
     *
     * @return array|array{bgy: string|null, mun: string|null, prv: string|null, reg: string|null}
     */
    public function parseKey(string $code): array
    {
        if (! preg_match('/^\d+:\d+:\d+:\d+$/D', $code)) {
            throw new \InvalidArgumentException('Invalid PSA classification key.');
        }

        $codeArray = explode(':', $code);

        return [
            'reg' => $codeArray[0] != 0 ? $codeArray[0] : null,
            'prv' => $codeArray[1] != 0 ? $codeArray[1] : null,
            'mun' => $codeArray[2] != 0 ? $codeArray[2] : null,
            'bgy' => $codeArray[3] != 0 ? $codeArray[3] : null,
        ];
    }

    /**
     * Summary of callApi
     *
     * @param  string  $endpoint  Geographic level to fetch from
     * @param  array  $parameters  Query parameters to pass to the API
     */
    private function callApi(string $endpoint, array $parameters = []): array
    {
        $policy = app(PsaClassificationPolicy::class);
        $policy->assertAllowed();
        if ($policy->mock()) {
            return app(MockPsaClassificationData::class)->get($endpoint, $parameters);
        }

        try {
            $url = $this->endpoint.'/'.$this->version.'/'.$endpoint;

            $response = Http::withQueryParameters([
                'token' => $this->apiKey,
                ...$parameters,
            ])
                ->timeout(15)
                ->retry(3, 200)
                ->get($url);

            $response->throw();

            $decodedResponse = $response->json();

            if (! is_array($decodedResponse) || ! isset($decodedResponse['count']) || ! is_array($decodedResponse['results'] ?? null)) {
                throw new \RuntimeException('PSA Classification returned an invalid response.');
            }
            if ($decodedResponse['count'] === 0) {
                return [];
            }

            $data = $decodedResponse['results'];

            return $data;
        } catch (ConnectionException|RequestException) {
            throw new \RuntimeException('PSA Classification request failed. Check the live service configuration or explicitly enable mock mode in an eligible environment.');
        }
    }

    /**
     * Summary of getRegions
     */
    public function getRegions(): array
    {
        try {
            return $this->callApi(
                'regions'
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Summary of getRegionOptions
     */
    public function getRegionOptions(): array
    {
        return collect($this->getRegions())
            ->mapWithKeys(function ($item) {
                return [$item['reg'].':0:0:0' => $item['area_name']];
            })
            ->toArray();
    }

    /**
     * Summary of getProvinces
     *
     * @param  string  $key  Region Code to filter provinces
     */
    public function getProvinces(string $key): array
    {
        try {
            return $this->callApi(
                'provinces',
                $this->parseKey($key),
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Summary of getProvinceOptions
     *
     * @param  string  $regionCode  Region code to filter provinces from
     */
    public function getProvinceOptions(string $regionCode): array
    {
        return collect($this->getProvinces($regionCode))
            ->sortBy('area_name')
            ->mapWithKeys(function ($item) {
                return [$item['reg'].':'.$item['prv'].':'.'0:0' => $item['area_name']];
            })
            ->toArray();
    }

    /**
     * Summary of getMunicipalities
     *
     * @param  string  $key  Region code to filter municipalities from
     */
    public function getMunicipalities(string $key): array
    {
        try {
            return $this->callApi(
                'municipalities',
                $this->parseKey($key),
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Summary of getMunicipalityOptions
     *
     * @param  string  $key  Region code to filter municipalities from
     */
    public function getMunicipalityOptions(string $key): array
    {
        return collect($this->getMunicipalities($key))
            ->sortBy('area_name')
            ->mapWithKeys(function ($item) {
                return [$item['reg'].':'.$item['prv'].':'.$item['mun'].':0' => $item['area_name']];
            })
            ->toArray();
    }

    /**
     * Summary of getBarangays
     *
     * @param  string  $key  Municipality or Province code to filter barangays from
     */
    public function getBarangays(string $key): array
    {
        try {
            return $this->callApi(
                'barangays',
                $this->parseKey($key)
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Summary of getBarangayOptions
     *
     * @param  string  $key  Region code, province code, or municipality code to filter barangays from
     */
    public function getBarangayOptions(string $key): array
    {
        return collect($this->getBarangays($key))
            ->sortBy('area_name')
            ->mapWithKeys(function ($item) {
                return [$item['reg'].':'.$item['prv'].':'.$item['mun'].':'.$item['bgy'] => $item['area_name']];
            })
            ->toArray();
    }
}
