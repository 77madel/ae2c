<?php

namespace Modules\LMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Modules\LMS\Models\Localization\City;
use Modules\LMS\Models\Localization\Country;
use Modules\LMS\Models\Localization\State;

class CitySeeder extends Seeder
{
    private const DATASET_PATH = 'Modules/LMS/database/seeders/data/countries-states-cities.json';
    private const CHUNK_SIZE = 1000;

    public function run(): void
    {
        $dataset = $this->loadDataset();
        if (! $dataset) {
            return;
        }

        Schema::disableForeignKeyConstraints();
        City::truncate();
        Schema::enableForeignKeyConstraints();

        $countries = Country::query()->get(['id', 'code', 'name']);
        $codeMap = [];
        $nameMap = [];
        foreach ($countries as $country) {
            if (! empty($country->code)) {
                $codeMap[strtoupper($country->code)] = $country->id;
            }
            if (! empty($country->name)) {
                $nameMap[strtoupper($country->name)] = $country->id;
            }
        }

        $stateLookup = State::query()
            ->get(['id', 'country_id', 'name'])
            ->groupBy('country_id')
            ->map(function ($states) {
                return $states->mapWithKeys(function ($state) {
                    return [mb_strtolower($state->name) => $state->id];
                });
            });

        $now = now();
        $batch = [];

        foreach ($dataset as $countryData) {
            $countryId = $this->resolveCountryId($countryData, $codeMap, $nameMap);
            if (! $countryId || empty($countryData['states'])) {
                continue;
            }

            $statesForCountry = $stateLookup->get($countryId);
            if (! $statesForCountry) {
                continue;
            }

            foreach ($countryData['states'] as $state) {
                if (empty($state['cities']) || empty($state['name'])) {
                    continue;
                }

                $stateId = $statesForCountry->get(mb_strtolower($state['name']));
                if (! $stateId) {
                    continue;
                }

                foreach ($state['cities'] as $city) {
                    $cityName = $city['name'] ?? null;
                    if (! $cityName) {
                        continue;
                    }

                    $batch[] = [
                        'country_id' => $countryId,
                        'state_id' => $stateId,
                        'name' => $cityName,
                        'status' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    if (count($batch) >= self::CHUNK_SIZE) {
                        City::insert($batch);
                        $batch = [];
                    }
                }
            }
        }

        if (! empty($batch)) {
            City::insert($batch);
        }
    }

    private function loadDataset(): ?array
    {
        $path = base_path(self::DATASET_PATH);

        if (! File::exists($path)) {
            $this->command?->error("Dataset introuvable : {$path}");
            return null;
        }

        $content = File::get($path);
        $data = json_decode($content, true);

        if (! is_array($data)) {
            $this->command?->error('Le dataset JSON est invalide.');
            return null;
        }

        return $data;
    }

    private function resolveCountryId(array $country, array $codeMap, array $nameMap): ?int
    {
        $candidates = [
            strtoupper($country['iso2'] ?? ''),
            strtoupper($country['iso3'] ?? ''),
            strtoupper($country['name'] ?? ''),
        ];

        foreach ($candidates as $candidate) {
            if (! $candidate) {
                continue;
            }

            if (isset($codeMap[$candidate])) {
                return $codeMap[$candidate];
            }

            if (isset($nameMap[$candidate])) {
                return $nameMap[$candidate];
            }
        }

        return null;
    }
}

