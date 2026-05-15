<?php

namespace Database\Seeders;

use App\Models\Drug;
use App\Models\Ingredient;
use App\Models\Prospectus;
use App\Models\ProspectusSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class DrugSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/drugs.json');

        if (! File::exists($path)) {
            throw new RuntimeException("İlaç veri dosyası bulunamadı: {$path}");
        }

        $data = json_decode(File::get($path), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('drugs.json geçersiz JSON: '.json_last_error_msg());
        }

        $drugs = $data['drugs'] ?? [];

        if (empty($drugs)) {
            $this->command?->warn('drugs.json içinde ilaç kaydı yok.');

            return;
        }

        $sectionKeys = config('prospectus.sections');
        $validPrescriptionTypes = config('drugs.prescription_types');
        $validForms = ['tablet', 'syrup', 'capsule', 'injection', 'other'];

        foreach ($drugs as $entry) {
            $prescriptionType = $entry['prescription_type'] ?? 'otc';
            if (! in_array($prescriptionType, $validPrescriptionTypes, true)) {
                $prescriptionType = 'otc';
            }

            $form = $entry['pharmaceutical_form'] ?? 'tablet';
            if (! in_array($form, $validForms, true)) {
                $form = 'other';
            }

            $attributes = [
                'trade_name' => $entry['trade_name'],
                'pharmaceutical_form' => $form,
                'manufacturer' => $entry['manufacturer'] ?? null,
                'barcode' => $entry['barcode'] ?? null,
                'license_number' => $entry['license_number'] ?? null,
                'prescription_type' => $prescriptionType,
            ];

            $drug = ! empty($entry['barcode'])
                ? Drug::updateOrCreate(['barcode' => $entry['barcode']], $attributes)
                : Drug::updateOrCreate(['trade_name' => $entry['trade_name']], $attributes);

            $ingredients = $entry['ingredients'] ?? [];
            if (is_string($ingredients)) {
                $ingredients = array_map('trim', explode(',', $ingredients));
            }
            $drug->ingredients()->sync(
                Ingredient::syncFromString(implode(', ', array_filter($ingredients)))
            );

            foreach ($entry['prospectuses'] ?? [] as $locale => $prospectusData) {
                $status = $prospectusData['status'] ?? 'published';
                $isPublished = $status === 'published';

                $prospectus = Prospectus::updateOrCreate(
                    ['drug_id' => $drug->id, 'locale' => $locale],
                    [
                        'status' => $status,
                        'published_at' => $isPublished ? now() : null,
                    ]
                );

                $sections = $prospectusData['sections'] ?? [];
                $order = 0;

                foreach ($sectionKeys as $key) {
                    ProspectusSection::updateOrCreate(
                        [
                            'prospectus_id' => $prospectus->id,
                            'section_key' => $key,
                        ],
                        [
                            'content' => $sections[$key] ?? '',
                            'sort_order' => $order++,
                        ]
                    );
                }
            }

            $this->command?->info("  ✓ {$drug->trade_name}");
        }

        $this->command?->info(count($drugs).' ilaç JSON dosyasından yüklendi.');
    }
}
