<?php

namespace Database\Seeders;

use App\Models\LocalMeeting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocalSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $locals = [
            'បន្ទប់ប្រជុំរដ្ឋបាលក្រោម',
            'បន្ទប់ប្រជុំរដ្ឋបាលលើ',
            'បន្ទប់ប្រជុំអាគារ A',
            'បន្ទប់ប្រជុំអាគារពហុប្រយោជន៍',
            'បន្ទប់ប្រជុំការិយាល័យរដ្ឋបាល'
        ];

        foreach($locals as $local){
            LocalMeeting::create([
                'title' => $local
            ]);
        }
    }
}
