<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;


class ExecutiveMembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Let's create 50 dummy registrations
        for ($i = 0; $i < 30; $i++) {
            DB::table('registrations')->insert([
                'membership_type' => $faker->randomElement(['general', 'life', 'associate']),
                'fullname' => $faker->name,
                'fullname_private' => $faker->boolean(20), 
                'date_of_birth' => $faker->date('Y-m-d', '2000-01-01'),
                'date_of_birth_private' => $faker->boolean(10),
                'graduated_from' => $faker->randomElement([
                    'University of Tokyo', 'Kyoto University', 'Osaka University', 'Tohoku University', 'Nagoya University'
                ]),
                'graduated_from_private' => $faker->boolean(10),
                'duration_of_study' => $faker->numberBetween(2, 6) . ' years',
                'duration_of_study_private' => $faker->boolean(10),
                'field_of_study' => $faker->randomElement([
                    'Engineering', 'Medicine', 'Agriculture', 'Environmental Science', 'Information Technology'
                ]),
                'field_of_study_private' => $faker->boolean(10),
                'degree_obtained' => $faker->randomElement(['BSc', 'MSc', 'PhD']),
                'degree_obtained_private' => $faker->boolean(10),
                'scholarship' => $faker->randomElement(['None', 'MEXT', 'JICA']),
                'scholarship_private' => $faker->boolean(10),
                'address' => $faker->address,
                'address_private' => $faker->boolean(10),
                'email' => $faker->unique()->safeEmail,
                'email_private' => $faker->boolean(10),
                'phone' => $faker->phoneNumber,
                'phone_private' => $faker->boolean(10),
                'occupation' => $faker->jobTitle,
                'occupation_private' => $faker->boolean(10),
                'organization' => $faker->company,
                'organization_private' => $faker->boolean(10),
                'image' => null,
                'image_private' => false,
                'document' => null,
                'document_private' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
