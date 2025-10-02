<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Division;
use App\Models\District;
use App\Models\School;

class SanFernandoLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Region I (Ilocos Region)
        $region = Region::firstOrCreate(
            ['code' => 'R01'],
            [
                'name' => 'Region I (Ilocos Region)',
                'description' => 'Ilocos Region',
                'is_active' => true
            ]
        );

        // Create Division: Schools Division of San Fernando City, La Union
        $division = Division::firstOrCreate(
            ['code' => 'SFCLU'],
            [
                'region_id' => $region->id,
                'name' => 'Schools Division of San Fernando City, La Union',
                'description' => 'San Fernando City Division',
                'is_active' => true
            ]
        );

        // Create Districts
        $district1 = District::firstOrCreate(
            ['code' => 'SFI'],
            [
                'division_id' => $division->id,
                'name' => 'San Fernando I District',
                'description' => 'San Fernando I District (North / West side of the city)',
                'is_active' => true
            ]
        );

        $district2 = District::firstOrCreate(
            ['code' => 'SFII'],
            [
                'division_id' => $division->id,
                'name' => 'San Fernando II District',
                'description' => 'San Fernando II District',
                'is_active' => true
            ]
        );

        // Public Senior High Schools in San Fernando I District
        $publicSchools = [
            [
                'name' => 'Bangbangolan National High School',
                'code' => 'BNHS',
                'school_type' => 'public_senior_high',
                'address' => 'Bangbangolan, San Fernando City, La Union',
                'is_active' => true
            ],
            [
                'name' => 'Dr. Quintin Balcita Sr. National High School',
                'code' => 'DQBNHS',
                'school_type' => 'public_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ],
            [
                'name' => 'San Fernando City SPED High School',
                'code' => 'SFCSPED',
                'school_type' => 'public_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ],
            [
                'name' => 'San Fernando South Central Integrated School',
                'code' => 'SFSCIS',
                'school_type' => 'public_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ]
        ];

        foreach ($publicSchools as $schoolData) {
            School::firstOrCreate(
                ['code' => $schoolData['code']],
                array_merge($schoolData, ['district_id' => $district1->id])
            );
        }

        // Private Senior High Schools in San Fernando I District
        $privateSchools = [
            [
                'name' => 'Christ the King College',
                'code' => 'CKC',
                'school_type' => 'private_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ],
            [
                'name' => 'Saint Louis College',
                'code' => 'SLC',
                'school_type' => 'private_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ],
            [
                'name' => 'Union Christian College',
                'code' => 'UCC',
                'school_type' => 'private_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ],
            [
                'name' => 'BHC Educational Institution, Inc.',
                'code' => 'BHC',
                'school_type' => 'private_senior_high',
                'address' => 'San Fernando City, La Union',
                'is_active' => true
            ]
        ];

        foreach ($privateSchools as $schoolData) {
            School::firstOrCreate(
                ['code' => $schoolData['code']],
                array_merge($schoolData, ['district_id' => $district1->id])
            );
        }

        $this->command->info('San Fernando City location data seeded successfully!');
        $this->command->info('Created:');
        $this->command->info('- 1 Region: Region I (Ilocos Region)');
        $this->command->info('- 1 Division: Schools Division of San Fernando City, La Union');
        $this->command->info('- 2 Districts: San Fernando I and San Fernando II');
        $this->command->info('- 8 Schools: 4 Public and 4 Private Senior High Schools');
    }
}