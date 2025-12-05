<?php

namespace Modules\LMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Modules\LMS\Models\Localization\City;
use Modules\LMS\Models\Localization\Country;
use Modules\LMS\Models\Localization\State;

class StateSeeder extends Seeder
{
    private const DATASET_PATH = 'Modules/LMS/database/seeders/data/countries-states-cities.json';
    private const CHUNK_SIZE = 1000;

    public function run(): void
    {
        $dataset = $this->loadDataset();
        if (! $dataset) {
            return;
        }

        $this->resetTables();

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

        $now = now();
        $batch = [];

        foreach ($dataset as $countryData) {
            $countryId = $this->resolveCountryId($countryData, $codeMap, $nameMap);
            if (! $countryId || empty($countryData['states'])) {
                continue;
            }

            foreach ($countryData['states'] as $state) {
                $stateName = $state['name'] ?? null;
                if (! $stateName) {
                    continue;
                }

                $batch[] = [
                    'country_id' => $countryId,
                    'name' => $stateName,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($batch) >= self::CHUNK_SIZE) {
                    State::insert($batch);
                    $batch = [];
                }
            }
        }

        if (! empty($batch)) {
            State::insert($batch);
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

    private function resetTables(): void
    {
        Schema::disableForeignKeyConstraints();
        City::truncate();
        State::truncate();
        Schema::enableForeignKeyConstraints();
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

