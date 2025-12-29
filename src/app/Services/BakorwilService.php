<?php

namespace App\Services;

class BakorwilService
{
    /**
     * Mengembalikan info Bakorwil berdasarkan nama kabupaten/kota.
     *
     * return [
     *   'unit_sentra' => 'Sentra Bakorwil III Malang',
     *   'wa_number'   => '628xxxxxxxxxxx',
     *   'wa_client_id'=> 'bakorwil_3',
     * ]
     */
    public function resolveByKabupaten(string $kabupatenKota): ?array
    {
        $kabupatenKota = trim($kabupatenKota);

        // normalize helper: lower, remove punctuation, remove prefixes like 'kabupaten' / 'kab.' / 'kota'
        $normalize = function ($s) {
            $s = strtolower(trim((string) $s));
            // remove common prefixes
            $s = preg_replace('/\b(kabupaten|kab\.?|kota)\b/i', '', $s);
            // remove punctuation and extra spaces
            $s = preg_replace('/[^a-z0-9\s]/i', ' ', $s);
            $s = preg_replace('/\s+/', ' ', $s);
            return trim($s);
        };

        $candidate = $normalize($kabupatenKota);

        $mapping = [
            // Bakorwil I Madiun
            'Sentra Bakorwil I Madiun' => [
                'wa_number'    => '6281234818261',
                'wa_client_id' => 'bakorwil_1',
                'wilayah'      => [
                    'Kabupaten Madiun',
                    'Kabupaten Magetan',
                    'Kabupaten Ngawi',
                    'Kabupaten Ponorogo',
                    'Kabupaten Trenggalek',
                    'Kabupaten Tulungagung',
                    'Kabupaten Pacitan',
                    'Kabupaten Kediri',
                    'Kota Madiun',
                    'Kota Kediri',
                ],
            ],

            // Bakorwil II Bojonegoro
            'Sentra Bakorwil II Bojonegoro' => [
                'wa_number'    => '6282139938943',
                'wa_client_id' => 'bakorwil_2',
                'wilayah'      => [
                    'Kabupaten Bojonegoro',
                    'Kabupaten Lamongan',
                    'Kabupaten Tuban',
                    'Kabupaten Jombang',
                    'Kabupaten Mojokerto',
                    'Kabupaten Gresik',
                    'Kabupaten Nganjuk',
                    'Kota Mojokerto',
                ],
            ],

            // Bakorwil III Malang
            'Sentra Bakorwil III Malang' => [
                'wa_number'    => '6283333333333',
                'wa_client_id' => 'bakorwil_3',
                'wilayah'      => [
                    'Kabupaten Malang',
                    'Kabupaten Pasuruan',
                    'Kabupaten Sidoarjo',
                    'Kabupaten Blitar',
                    'Kota Blitar',
                    'Kota Malang',
                    'Kota Batu',
                    'Kota Pasuruan',
                    'Kota Surabaya',
                ],
            ],

            // Bakorwil IV Pamekasan
            'Sentra Bakorwil IV Pamekasan' => [
                'wa_number'    => '6284444444444',
                'wa_client_id' => 'bakorwil_4',
                'wilayah'      => [
                    'Kabupaten Pamekasan',
                    'Kabupaten Bangkalan',
                    'Kabupaten Sampang',
                    'Kabupaten Sumenep',
                ],
            ],

            // Bakorwil V Jember
            'Sentra Bakorwil V Jember' => [
                'wa_number'    => '6285555555555',
                'wa_client_id' => 'bakorwil_5',
                'wilayah'      => [
                    'Kabupaten Jember',
                    'Kabupaten Lumajang',
                    'Kabupaten Bondowoso',
                    'Kabupaten Situbondo',
                    'Kabupaten Probolinggo',
                    'Kabupaten Banyuwangi',
                    'Kota Probolinggo',
                ],
            ],
        ];

        foreach ($mapping as $unitSentra => $data) {
            foreach ($data['wilayah'] as $wil) {
                $normWil = $normalize($wil);
                // exact normalized match
                if ($normWil === $candidate) {
                    return [
                        'unit_sentra'  => $unitSentra,
                        'wa_number'    => $data['wa_number'],
                        'wa_client_id' => $data['wa_client_id'],
                    ];
                }
                // also allow candidate to be contained in wilayah or vice versa
                if ($candidate !== '' && (str_contains($normWil, $candidate) || str_contains($candidate, $normWil))) {
                    return [
                        'unit_sentra'  => $unitSentra,
                        'wa_number'    => $data['wa_number'],
                        'wa_client_id' => $data['wa_client_id'],
                    ];
                }
            }
        }

        return null; // tidak ketemu
    }
}
