<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MemberSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $members = [
            'ប្រធានដេប៉ាតឺម៉ង់គ្រប់ផ្នែក',
            'ប្រធានដេប៉ាតឺម៉ង់ជំនាញបច្ចេកវិទ្យាកុំព្យូទ័រ',
            'ប្រធានដេប៉ាតឺម៉ង់ជំនាញបច្ចេកវិទ្យាកអាហារ',
            'ប្រធានដេប៉ាតឺម៉ង់ជំនាញបច្ចេកវិទ្យាអគ្គីសនី',
            'ប្រធានដេប៉ាតឺម៉ង់ជំនាញវិទ្យាសាស្រ្ដសត្ត',
            'ប្រធានដេប៉ាតឺម៉ង់ជំនាញវិទ្យាសាស្រ្ដដំណាំ',
            'លោកគ្រូ អ្នកគ្រូគ្រប់ជំនាញទាំងអស់',
            'បុគ្គលិកទាំងអស់',
            'លោកគ្រូ អ្នកគ្រូ និងសិស្សនិស្សិតគ្រប់ជំនាញទាំងអស់',
            'បុគ្គលិកផ្នែកការិយាល័យកិច្ចនិស្សិត និងរដ្ឋបាល'
        ];

        foreach($members as $m){
            Member::create([
                'title' => $m
            ]);
        }

    }
}
