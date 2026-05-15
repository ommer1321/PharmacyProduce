<?php

namespace Database\Seeders;

use App\Models\Drug;
use App\Models\Ingredient;
use App\Models\Prospectus;
use App\Models\ProspectusSection;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pharmacy.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Demo User',
            'email' => 'user@pharmacy.local',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $samples = [
            [
                'trade_name' => 'Parol 500 mg Tablet',
                'form' => 'tablet',
                'manufacturer' => 'Atabay',
                'barcode' => '8699523095126',
                'prescription_type' => 'otc',
                'ingredients' => 'Parasetamol',
                'sections_tr' => [
                    'indications' => 'Ağrı ve ateş tedavisinde kullanılır.',
                    'dosage' => 'Yetişkinlerde 500 mg-1 g, günde 3-4 kez.',
                    'contraindications' => 'Karaciğer yetmezliğinde dikkatli kullanılmalıdır.',
                    'adverse_effects' => 'Nadiren deri döküntüsü görülebilir.',
                ],
                'sections_en' => [
                    'indications' => 'Used for pain and fever relief.',
                    'dosage' => 'Adults: 500 mg-1 g, 3-4 times daily.',
                    'contraindications' => 'Use with caution in hepatic impairment.',
                    'adverse_effects' => 'Skin rash may rarely occur.',
                ],
            ],
            [
                'trade_name' => 'Augmentin BID 1000 mg Tablet',
                'form' => 'tablet',
                'manufacturer' => 'GSK',
                'barcode' => '8699501010184',
                'prescription_type' => 'red',
                'ingredients' => 'Amoksisilin, Klavulanik asit',
                'sections_tr' => [
                    'indications' => 'Bakteriyel enfeksiyonların tedavisinde.',
                    'warnings' => 'Penisilin alerjisi olanlarda kullanılmamalıdır.',
                ],
                'sections_en' => [
                    'indications' => 'Treatment of bacterial infections.',
                    'warnings' => 'Do not use in patients with penicillin allergy.',
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $drug = Drug::create([
                'trade_name' => $sample['trade_name'],
                'pharmaceutical_form' => $sample['form'],
                'manufacturer' => $sample['manufacturer'],
                'barcode' => $sample['barcode'] ?? null,
                'prescription_type' => $sample['prescription_type'] ?? 'otc',
                'license_number' => 'RUH-'.rand(10000, 99999),
            ]);

            $drug->ingredients()->sync(
                Ingredient::syncFromString($sample['ingredients'])
            );

            foreach (['tr' => $sample['sections_tr'], 'en' => $sample['sections_en']] as $locale => $sections) {
                $prospectus = Prospectus::create([
                    'drug_id' => $drug->id,
                    'locale' => $locale,
                    'status' => 'published',
                    'published_at' => now(),
                ]);

                $order = 0;
                foreach (config('prospectus.sections') as $key) {
                    ProspectusSection::create([
                        'prospectus_id' => $prospectus->id,
                        'section_key' => $key,
                        'content' => $sections[$key] ?? '',
                        'sort_order' => $order++,
                    ]);
                }
            }
        }
    }
}
