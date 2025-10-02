<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Division;
use App\Models\District;
use App\Models\School;

class LocationHierarchySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Regions - Only Region I
        $regions = [
            ['name' => 'Region I', 'code' => 'R01', 'description' => 'Ilocos Region'],
        ];

        foreach ($regions as $regionData) {
            Region::firstOrCreate(['code' => $regionData['code']], $regionData);
        }

        // Create Divisions for Region I - Only La Union Division
        $region1 = Region::where('code', 'R01')->first();
        $region1Divisions = [
            ['name' => 'La Union Division', 'code' => 'R01-LU', 'description' => 'La Union Province Division'],
        ];

        foreach ($region1Divisions as $divisionData) {
            Division::firstOrCreate(['code' => $divisionData['code']], array_merge($divisionData, ['region_id' => $region1->id]));
        }

        // Create Districts and Schools for La Union Division
        $laUnionDivision = Division::where('code', 'R01-LU')->first();
        $laUnionDistricts = [
            ['name' => 'San Fernando I District', 'code' => 'R01-LU-SF1', 'description' => 'San Fernando I District (North/West side of the city)'],
            ['name' => 'San Fernando II District', 'code' => 'R01-LU-SF2', 'description' => 'San Fernando II District (Central/South side of the city)'],
        ];

        foreach ($laUnionDistricts as $districtData) {
            District::firstOrCreate(['code' => $districtData['code']], array_merge($districtData, ['division_id' => $laUnionDivision->id]));
        }

        // Schools in San Fernando I District (North/West side)
        $sanFernando1District = District::where('code', 'R01-LU-SF1')->first();
        $sanFernando1Schools = [
            // Public Senior High Schools
            [
                'name' => 'Bangbangolan National High School',
                'code' => 'R01-LU-SF1-HS01',
                'school_type' => 'secondary',
                'address' => 'Bangbangolan, San Fernando City, La Union',
                'phone' => '072-242-1001',
                'email' => 'bangbangolan.nhs@deped.gov.ph',
                'principal_name' => 'Dr. Maria Santos'
            ],
            [
                'name' => 'Dr. Quintin Balcita Sr. National High School',
                'code' => 'R01-LU-SF1-HS02',
                'school_type' => 'secondary',
                'address' => 'San Fernando City, La Union',
                'phone' => '072-242-1002',
                'email' => 'balcita.nhs@deped.gov.ph',
                'principal_name' => 'Dr. Juan Dela Cruz'
            ],
            [
                'name' => 'San Fernando City SPED High School',
                'code' => 'R01-LU-SF1-HS03',
                'school_type' => 'secondary',
                'address' => 'San Fernando City, La Union',
                'phone' => '072-242-1003',
                'email' => 'sf.sped@deped.gov.ph',
                'principal_name' => 'Dr. Ana Rodriguez'
            ],
            [
                'name' => 'San Fernando South Central Integrated School',
                'code' => 'R01-LU-SF1-IS01',
                'school_type' => 'integrated',
                'address' => 'South Central, San Fernando City, La Union',
                'phone' => '072-242-1004',
                'email' => 'sf.southcentral@deped.gov.ph',
                'principal_name' => 'Dr. Carlos Mendoza'
            ],
            // Private Senior High Schools
            [
                'name' => 'Christ the King College',
                'code' => 'R01-LU-SF1-PR01',
                'school_type' => 'private',
                'address' => 'San Fernando City, La Union',
                'phone' => '072-242-2001',
                'email' => 'info@ctkcollege.edu.ph',
                'principal_name' => 'Dr. Elena Torres'
            ],
            [
                'name' => 'Saint Louis College',
                'code' => 'R01-LU-SF1-PR02',
                'school_type' => 'private',
                'address' => 'San Fernando City, La Union',
                'phone' => '072-242-2002',
                'email' => 'info@slc.edu.ph',
                'principal_name' => 'Dr. Miguel Garcia'
            ],
            [
                'name' => 'Union Christian College',
                'code' => 'R01-LU-SF1-PR03',
                'school_type' => 'private',
                'address' => 'San Fernando City, La Union',
                'phone' => '072-242-2003',
                'email' => 'info@ucc.edu.ph',
                'principal_name' => 'Dr. Rosa Martinez'
            ],
            [
                'name' => 'BHC Educational Institution, Inc.',
                'code' => 'R01-LU-SF1-PR04',
                'school_type' => 'private',
                'address' => 'San Fernando City, La Union',
                'phone' => '072-242-2004',
                'email' => 'info@bhc.edu.ph',
                'principal_name' => 'Dr. Antonio Cruz'
            ],
        ];

        foreach ($sanFernando1Schools as $schoolData) {
            School::firstOrCreate(['code' => $schoolData['code']], array_merge($schoolData, ['district_id' => $sanFernando1District->id]));
        }

        // Schools in San Fernando II District (Central/South side)
        $sanFernando2District = District::where('code', 'R01-LU-SF2')->first();
        $sanFernando2Schools = [
            // Public Senior High Schools
            [
                'name' => 'La Union National High School',
                'code' => 'R01-LU-SF2-HS01',
                'school_type' => 'secondary',
                'address' => 'Central, San Fernando City, La Union',
                'phone' => '072-242-3001',
                'email' => 'lunhs@deped.gov.ph',
                'principal_name' => 'Dr. Patricia Lopez'
            ],
            [
                'name' => 'La Union National High School – Sacyud Annex',
                'code' => 'R01-LU-SF2-HS02',
                'school_type' => 'secondary',
                'address' => 'Sacyud, San Fernando City, La Union',
                'phone' => '072-242-3002',
                'email' => 'lunhs.sacyud@deped.gov.ph',
                'principal_name' => 'Dr. Roberto Silva'
            ],
        ];

        foreach ($sanFernando2Schools as $schoolData) {
            School::firstOrCreate(['code' => $schoolData['code']], array_merge($schoolData, ['district_id' => $sanFernando2District->id]));
        }
    }
}