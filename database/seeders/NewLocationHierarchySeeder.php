<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Division;
use App\Models\District;
use App\Models\School;

class NewLocationHierarchySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks temporarily
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Delete all existing data in reverse order to respect foreign key constraints
        School::truncate();
        District::truncate();
        Division::truncate();
        Region::truncate();
        
        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Region I (Ilocos Region)
        $region = Region::create([
            'name' => 'Region I',
            'code' => 'R01',
            'description' => 'Ilocos Region',
            'is_active' => true
        ]);

        // Define all divisions with their districts and schools
        $divisionsData = [
            [
                'name' => 'Alaminos City',
                'code' => 'R01-ALC',
                'description' => 'Alaminos City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-ALC-D1',
                        'description' => 'Alaminos City District 1',
                        'schools' => [
                            [
                                'name' => 'Alaminos City National High School',
                                'code' => 'R01-ALC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Alaminos City, Pangasinan',
                                'phone' => '075-551-0001',
                                'email' => 'alaminos.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Maria Santos'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-ALC-D2',
                        'description' => 'Alaminos City District 2',
                        'schools' => [
                            [
                                'name' => 'Cayucay National High School',
                                'code' => 'R01-ALC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Cayucay, Alaminos City, Pangasinan',
                                'phone' => '075-551-0002',
                                'email' => 'cayucay.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Juan Dela Cruz'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Batac City Division',
                'code' => 'R01-BTC',
                'description' => 'Batac City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-BTC-D1',
                        'description' => 'Batac City District 1',
                        'schools' => [
                            [
                                'name' => 'Batac National High School',
                                'code' => 'R01-BTC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Batac City, Ilocos Norte',
                                'phone' => '077-792-0001',
                                'email' => 'batac.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Ana Rodriguez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-BTC-D2',
                        'description' => 'Batac City District 2',
                        'schools' => [
                            [
                                'name' => 'City of Batac NHS Rayuray',
                                'code' => 'R01-BTC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Rayuray, Batac City, Ilocos Norte',
                                'phone' => '077-792-0002',
                                'email' => 'batac.rayuray@deped.gov.ph',
                                'principal_name' => 'Dr. Carlos Mendoza'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Candon City',
                'code' => 'R01-CDC',
                'description' => 'Candon City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-CDC-D1',
                        'description' => 'Candon City District 1',
                        'schools' => [
                            [
                                'name' => 'Candon City High School',
                                'code' => 'R01-CDC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Candon City, Ilocos Sur',
                                'phone' => '077-674-0001',
                                'email' => 'candon.hs@deped.gov.ph',
                                'principal_name' => 'Dr. Elena Torres'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-CDC-D2',
                        'description' => 'Candon City District 2',
                        'schools' => [
                            [
                                'name' => 'Sto. Tomas National High School',
                                'code' => 'R01-CDC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Sto. Tomas, Candon City, Ilocos Sur',
                                'phone' => '077-674-0002',
                                'email' => 'sto.tomas.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Miguel Garcia'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Dagupan City',
                'code' => 'R01-DGC',
                'description' => 'Dagupan City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-DGC-D1',
                        'description' => 'Dagupan City District 1',
                        'schools' => [
                            [
                                'name' => 'Dagupan City NHS',
                                'code' => 'R01-DGC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Dagupan City, Pangasinan',
                                'phone' => '075-515-0001',
                                'email' => 'dagupan.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Rosa Martinez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-DGC-D2',
                        'description' => 'Dagupan City District 2',
                        'schools' => [
                            [
                                'name' => 'East Central Integrated School',
                                'code' => 'R01-DGC-D2-S01',
                                'school_type' => 'integrated',
                                'address' => 'East Central, Dagupan City, Pangasinan',
                                'phone' => '075-515-0002',
                                'email' => 'east.central@deped.gov.ph',
                                'principal_name' => 'Dr. Antonio Cruz'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Ilocos Norte (Province)',
                'code' => 'R01-ILN',
                'description' => 'Ilocos Norte Province Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-ILN-D1',
                        'description' => 'Ilocos Norte District 1',
                        'schools' => [
                            [
                                'name' => 'Pagudpud NHS',
                                'code' => 'R01-ILN-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Pagudpud, Ilocos Norte',
                                'phone' => '077-676-0001',
                                'email' => 'pagudpud.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Patricia Lopez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-ILN-D2',
                        'description' => 'Ilocos Norte District 2',
                        'schools' => [
                            [
                                'name' => 'Marcos National High School',
                                'code' => 'R01-ILN-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Marcos, Ilocos Norte',
                                'phone' => '077-676-0002',
                                'email' => 'marcos.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Roberto Silva'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Ilocos Sur (Province)',
                'code' => 'R01-ILS',
                'description' => 'Ilocos Sur Province Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-ILS-D1',
                        'description' => 'Ilocos Sur District 1',
                        'schools' => [
                            [
                                'name' => 'Bantay National High School',
                                'code' => 'R01-ILS-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Bantay, Ilocos Sur',
                                'phone' => '077-722-0001',
                                'email' => 'bantay.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Maria Santos'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-ILS-D2',
                        'description' => 'Ilocos Sur District 2',
                        'schools' => [
                            [
                                'name' => 'Tagudin National High School',
                                'code' => 'R01-ILS-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Tagudin, Ilocos Sur',
                                'phone' => '077-722-0002',
                                'email' => 'tagudin.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Juan Dela Cruz'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'La Union (Province)',
                'code' => 'R01-LAU',
                'description' => 'La Union Province Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-LAU-D1',
                        'description' => 'La Union District 1 (Luna District I)',
                        'schools' => [
                            [
                                'name' => 'Canbarbusuy National High School (Luna District I)',
                                'code' => 'R01-LAU-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Canbarbusuy, Luna, La Union',
                                'phone' => '072-607-0001',
                                'email' => 'canbarbusuy.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Ana Rodriguez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-LAU-D2',
                        'description' => 'La Union District 2',
                        'schools' => [
                            [
                                'name' => 'Tubao National High School',
                                'code' => 'R01-LAU-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Tubao, La Union',
                                'phone' => '072-607-0002',
                                'email' => 'tubao.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Carlos Mendoza'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Laoag City',
                'code' => 'R01-LAC',
                'description' => 'Laoag City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-LAC-D1',
                        'description' => 'Laoag City District 1',
                        'schools' => [
                            [
                                'name' => 'Gabu National High School',
                                'code' => 'R01-LAC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Gabu, Laoag City, Ilocos Norte',
                                'phone' => '077-770-0001',
                                'email' => 'gabu.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Elena Torres'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-LAC-D2',
                        'description' => 'Laoag City District 2',
                        'schools' => [
                            [
                                'name' => 'Ilocos Norte National High School',
                                'code' => 'R01-LAC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Laoag City, Ilocos Norte',
                                'phone' => '077-770-0002',
                                'email' => 'ilocos.norte.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Miguel Garcia'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Pangasinan I (Lingayen)',
                'code' => 'R01-PG1',
                'description' => 'Pangasinan I Division (Lingayen)',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-PG1-D1',
                        'description' => 'Pangasinan I District 1',
                        'schools' => [
                            [
                                'name' => 'Mangatarem National High School',
                                'code' => 'R01-PG1-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Mangatarem, Pangasinan',
                                'phone' => '075-555-0001',
                                'email' => 'mangatarem.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Rosa Martinez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-PG1-D2',
                        'description' => 'Pangasinan I District 2 (Malasiqui District 2)',
                        'schools' => [
                            [
                                'name' => 'Tobor National High School (Malasiqui District 2)',
                                'code' => 'R01-PG1-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Tobor, Malasiqui, Pangasinan',
                                'phone' => '075-555-0002',
                                'email' => 'tobor.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Antonio Cruz'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Pangasinan II (Binalonan)',
                'code' => 'R01-PG2',
                'description' => 'Pangasinan II Division (Binalonan)',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-PG2-D1',
                        'description' => 'Pangasinan II District 1 (Asingan District 1)',
                        'schools' => [
                            [
                                'name' => 'Luciano Millan National High School (Asingan District 1)',
                                'code' => 'R01-PG2-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Asingan, Pangasinan',
                                'phone' => '075-556-0001',
                                'email' => 'luciano.millan.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Patricia Lopez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-PG2-D2',
                        'description' => 'Pangasinan II District 2',
                        'schools' => [
                            [
                                'name' => 'San Fabian National High School',
                                'code' => 'R01-PG2-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'San Fabian, Pangasinan',
                                'phone' => '075-556-0002',
                                'email' => 'san.fabian.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Roberto Silva'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'San Carlos City',
                'code' => 'R01-SCC',
                'description' => 'San Carlos City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-SCC-D1',
                        'description' => 'San Carlos City District 1',
                        'schools' => [
                            [
                                'name' => 'Malacañang National High School',
                                'code' => 'R01-SCC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Malacañang, San Carlos City, Pangasinan',
                                'phone' => '075-532-0001',
                                'email' => 'malacanang.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Maria Santos'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-SCC-D2',
                        'description' => 'San Carlos City District 2',
                        'schools' => [
                            [
                                'name' => 'Bolingit National High School',
                                'code' => 'R01-SCC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Bolingit, San Carlos City, Pangasinan',
                                'phone' => '075-532-0002',
                                'email' => 'bolingit.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Juan Dela Cruz'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'San Fernando City',
                'code' => 'R01-SFC',
                'description' => 'San Fernando City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-SFC-D1',
                        'description' => 'San Fernando City District 1',
                        'schools' => [
                            [
                                'name' => 'La Union NHS',
                                'code' => 'R01-SFC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'San Fernando City, La Union',
                                'phone' => '072-242-0001',
                                'email' => 'la.union.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Ana Rodriguez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-SFC-D2',
                        'description' => 'San Fernando City District 2',
                        'schools' => [
                            [
                                'name' => 'San Fernando City National Vocational High School',
                                'code' => 'R01-SFC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'San Fernando City, La Union',
                                'phone' => '072-242-0002',
                                'email' => 'sf.nvhs@deped.gov.ph',
                                'principal_name' => 'Dr. Carlos Mendoza'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Urdaneta City',
                'code' => 'R01-URC',
                'description' => 'Urdaneta City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-URC-D1',
                        'description' => 'Urdaneta City District 1',
                        'schools' => [
                            [
                                'name' => 'Palina East National High School',
                                'code' => 'R01-URC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Palina East, Urdaneta City, Pangasinan',
                                'phone' => '075-568-0001',
                                'email' => 'palina.east.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Elena Torres'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-URC-D2',
                        'description' => 'Urdaneta City District 2',
                        'schools' => [
                            [
                                'name' => 'Urdaneta City National High School',
                                'code' => 'R01-URC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Urdaneta City, Pangasinan',
                                'phone' => '075-568-0002',
                                'email' => 'urdaneta.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Miguel Garcia'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Vigan City',
                'code' => 'R01-VGC',
                'description' => 'Vigan City Division',
                'districts' => [
                    [
                        'name' => 'District 1',
                        'code' => 'R01-VGC-D1',
                        'description' => 'Vigan City District 1',
                        'schools' => [
                            [
                                'name' => 'Vigan West National High School',
                                'code' => 'R01-VGC-D1-S01',
                                'school_type' => 'secondary',
                                'address' => 'Vigan City, Ilocos Sur',
                                'phone' => '077-722-0003',
                                'email' => 'vigan.west.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Rosa Martinez'
                            ]
                        ]
                    ],
                    [
                        'name' => 'District 2',
                        'code' => 'R01-VGC-D2',
                        'description' => 'Vigan City District 2',
                        'schools' => [
                            [
                                'name' => 'Ilocos Sur National High School',
                                'code' => 'R01-VGC-D2-S01',
                                'school_type' => 'secondary',
                                'address' => 'Vigan City, Ilocos Sur',
                                'phone' => '077-722-0004',
                                'email' => 'ilocos.sur.nhs@deped.gov.ph',
                                'principal_name' => 'Dr. Antonio Cruz'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        // Create divisions, districts, and schools
        foreach ($divisionsData as $divisionData) {
            $division = Division::create([
                'region_id' => $region->id,
                'name' => $divisionData['name'],
                'code' => $divisionData['code'],
                'description' => $divisionData['description'],
                'is_active' => true
            ]);

            foreach ($divisionData['districts'] as $districtData) {
                $district = District::create([
                    'division_id' => $division->id,
                    'name' => $districtData['name'],
                    'code' => $districtData['code'],
                    'description' => $districtData['description'],
                    'is_active' => true
                ]);

                foreach ($districtData['schools'] as $schoolData) {
                    School::create([
                        'district_id' => $district->id,
                        'name' => $schoolData['name'],
                        'code' => $schoolData['code'],
                        'school_type' => $schoolData['school_type'],
                        'address' => $schoolData['address'],
                        'phone' => $schoolData['phone'],
                        'email' => $schoolData['email'],
                        'principal_name' => $schoolData['principal_name'],
                        'is_active' => true
                    ]);
                }
            }
        }

        $this->command->info('Successfully seeded new location hierarchy data!');
        $this->command->info('Created:');
        $this->command->info('- 1 Region (Region I)');
        $this->command->info('- ' . count($divisionsData) . ' Divisions');
        $this->command->info('- ' . array_sum(array_map(fn($div) => count($div['districts']), $divisionsData)) . ' Districts');
        $this->command->info('- ' . array_sum(array_map(fn($div) => array_sum(array_map(fn($dist) => count($dist['schools']), $div['districts'])), $divisionsData)) . ' Schools');
    }
}
