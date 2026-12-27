<?php

namespace Database\Seeders;

use App\Models\BookCodeAbbreviation;
use Illuminate\Database\Seeder;

class BookCodeAbbreviationSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'computer_science'          => 'CSIT',
            'artificial_intelligence'   => 'AIDS',
            'engineering'               => 'ENGT',
            'mathematics'               => 'MATH',
            'physical_sciences'         => 'PHYS',
            'biological_sciences'       => 'BIOS',
            'health_sciences'           => 'HLTH',
            'public_health'             => 'PUBH',
            'agriculture'               => 'AGRI',
            'environmental_sciences'    => 'ENVS',
            'business'                  => 'BUSM',
            'economics'                 => 'ECOF',
            'accounting'                => 'ACCT',
            'marketing'                 => 'MKTG',
            'entrepreneurship'          => 'ENTR',
            'law'                       => 'LAW',
            'education'                 => 'EDUC',
            'social_sciences'           => 'SOSC',
            'psychology'                => 'PSYC',
            'political_science'         => 'POLS',
            'humanities'                => 'HUM',
            'philosophy'                => 'PHIL',
            'languages'                 => 'LANG',
            'literature'                => 'LIT',
            'history'                   => 'HIST',
            'geography'                 => 'GEOG',
            'religion'                  => 'THEO',
            'arts'                      => 'ARTS',
            'architecture'              => 'ARCH',
            'children'                  => 'CHLD',
            'fiction'                   => 'FIC',
            'non_fiction'               => 'NFIC',
            'biographies'               => 'BIOG',
            'self_help'                 => 'SELF',
            'leadership'                => 'LEAD',
            'research'                  => 'RSCH',
            'journals'                  => 'JRNL',
            'theses'                    => 'THES',
            'government'                => 'GOVT',
            'policies'                  => 'POLY',
            'reports'                   => 'RPTS',
            'reference'                 => 'REF',
            'oer'                       => 'OER',
            'newspapers'                => 'NEWS',
            'encyclopedias'             => 'ENC',
        ];

        foreach ($map as $category => $abbr) {
            BookCodeAbbreviation::updateOrCreate(
                ['category' => $category],
                ['abbreviation' => $abbr, 'is_active' => true]
            );
        }
    }
}