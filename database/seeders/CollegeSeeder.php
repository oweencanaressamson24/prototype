<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;

class CollegeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colleges = [
            ['college' => 'CS', 'description' => 'College of Science'],
            ['college' => 'CN', 'description' => 'College of Nursing'],
            ['college' => 'CAL', 'description' => 'College of Arts and Letters'],
            ['college' => 'CE', 'description' => 'College of Education'],
            ['college' => 'IPESR', 'description' => 'Institute of Physical Education, Sports and Recreation'],
            ['college' => 'CIT', 'description' => 'College of Industrial Technology'],
            ['college' => 'CL', 'description' => 'College of Law'],
            ['college' => 'JMRIGD', 'description' => 'Jesse M. Robredo Institute of Governance and Development'],
            ['college' => 'CM', 'description' => 'College of Medicine'],
            ['college' => 'CDM', 'description' => 'College of Dental Medicine'],
            ['college' => 'GS', 'description' => 'Graduate School'],
            ['college' => 'CBEM', 'description' => 'College of Business, Economics and Management'],
            ['college' => 'CSSP', 'description' => 'College of Social Sciences and Philosophy'],
            ['college' => 'CENG', 'description' => 'College of Engineering'],
            ['college' => 'IDeA', 'description' => 'Institute of Design and Architecture'],
            ['college' => 'GUINOBATAN', 'description' => 'Guinobatan'],
            ['college' => 'POLANGUI', 'description' => 'Polangui'],
            ['college' => 'TABACO', 'description' => 'Tabaco'],
            ['college' => 'GUBAT', 'description' => 'Gubat'],
        ];

        foreach ($colleges as $college) {
            College::firstOrCreate(
                ['college' => $college['college']],
                ['description' => $college['description']]
            );
        }
    }
}
