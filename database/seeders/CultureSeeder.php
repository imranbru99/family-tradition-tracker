<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Puthandu and Vishu'],
            [
                'title' => 'Puthandu and Vishu',
                'happened_on' => '14 April 2026',
                'place' => 'Tamil Nadu and Kerala',
                'summary' => 'Tamil and Malayalam new years on the same solar day, with different tables: the kani viewing in Kerala, the mango-leaf toranam in Tamil homes.',
                'practice' => 'Do not merge the menus.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Durga Puja'],
            [
                'title' => 'Durga Puja',
                'happened_on' => '16–21 October 2026',
                'place' => 'Bengal',
                'summary' => 'Shashthi on the 16th through the Bengal visarjan on the 21st, in the New Delhi listing of the Bengal calendar.',
                'practice' => 'The pandal is a neighbourhood. Vijaya is the greeting after the immersion.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Diwali'],
            [
                'title' => 'Diwali',
                'happened_on' => '8 November 2026',
                'place' => 'India and the diaspora',
                'summary' => 'Lakshmi puja on Sunday 8 November in the New Delhi panchang. Dhanteras is the 6th. Chhoti Diwali is the 7th. Kali Puja is the same night in Bengal.',
                'practice' => 'Oil lamps, not a single national firework law. Check the city\'s ban.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Shoes and the shrine'],
            [
                'title' => 'Shoes and the shrine',
                'happened_on' => 'A visit',
                'place' => 'Temples, gurdwaras, mosques',
                'summary' => 'Shoes come off. Heads are covered in a gurdwara and a mosque. A Hindu temple\'s rule is on the door.',
                'practice' => 'Read the door of the building you are actually entering.',
                'source' => 'Place rules',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Holi'],
            [
                'title' => 'Holi',
                'happened_on' => '4 March 2026',
                'place' => 'India',
                'summary' => 'Rangwali Holi on Wednesday 4 March for New Delhi. Holika Dahan is the night before, 3 March.',
                'practice' => 'Colours stain. Ask before you put colour on a stranger. The date can move a day outside Delhi.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ugadi and Gudi Padwa'],
            [
                'title' => 'Ugadi and Gudi Padwa',
                'happened_on' => '19 March 2026',
                'place' => 'Deccan and Maharashtra',
                'summary' => 'The new year for several lunar calendars, listed together on 19 March and not identical in rite.',
                'practice' => 'Say which calendar the family reads.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
    }
}
