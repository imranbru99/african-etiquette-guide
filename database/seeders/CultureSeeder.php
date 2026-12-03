<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Eid durbar'],
            [
                'title' => 'Eid durbar',
                'happened_on' => 'The days after Eid',
                'place' => 'Northern Nigerian emirates',
                'summary' => 'Horsemen and the emir\'s procession in cities such as Kano. It is emirate pageantry, not a national dance of Nigeria.',
                'practice' => 'Name the emirate.',
                'source' => 'Emirate custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Umhlanga'],
            [
                'title' => 'Umhlanga',
                'happened_on' => 'Late August or early September',
                'place' => 'Eswatini',
                'summary' => 'The reed dance. The kingdom publishes the week. Unmarried women carry reed.',
                'practice' => 'Use the year\'s royal announcement. Do not invent the day.',
                'source' => 'Eswatini royal calendar',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jollof is an argument'],
            [
                'title' => 'Jollof is an argument',
                'happened_on' => 'A pot of rice',
                'place' => 'Ghana, Nigeria, Senegal',
                'summary' => 'Tomato rice. Ghanaian, Nigerian, and Senegalese thieboudienne are three pots.',
                'practice' => 'Name the country on the card or do not print the card.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Injera and the fast'],
            [
                'title' => 'Injera and the fast',
                'happened_on' => 'A shared tray',
                'place' => 'Ethiopia and Eritrea',
                'summary' => 'A sour flatbread. During the Orthodox fast the tray is vegan in many houses.',
                'practice' => 'Eat from the side in front of you.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kente is Akan'],
            [
                'title' => 'Kente is Akan',
                'happened_on' => 'A cloth with a name',
                'place' => 'Ghana',
                'summary' => 'Kente strips have names and occasions. Not every West African cloth is kente. Wax print is a different industry.',
                'practice' => 'Ask the wearer what the cloth is called.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Anansi'],
            [
                'title' => 'Anansi',
                'happened_on' => 'A spider',
                'place' => 'Akan telling, then the Caribbean',
                'summary' => 'A trickster. The Akan story and the Jamaican Anansi are cousins, not the same text.',
                'practice' => 'Say where you heard it.',
                'source' => 'Public folktale',
            ]
        );
    }
}
