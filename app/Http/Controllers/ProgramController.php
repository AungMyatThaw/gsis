<?php

namespace App\Http\Controllers;

class ProgramController extends Controller
{
    public function index()
    {
        $context =  [
            'receptionist' => [
                'title' => 'Receptionist Programme',
                'description' => 'Early years programme that builds basic skills.',
                'subjects' => [
                    ['title' => 'Mathematics', 'description' => 'Counting and simple shapes.'],
                    ['title' => 'English', 'description' => 'Letters, sounds and first words.'],
                ],
            ],
            'primary' => [
                'title' => 'Primary Education',
                'description' => 'Building strong foundations in essential subjects.',
                'subjects' => [
                    ['title' => 'Mathematics', 'description' => 'Numerical skills and logical thinking.'],
                    ['title' => 'English', 'description' => 'Reading, writing and communication.'],
                    ['title' => 'Myanmar', 'description' => 'Myanmar language and literacy.'],
                ],
            ],
            'secondary' => [
                'title' => 'Secondary Education',
                'description' => 'Preparing students for advanced academic study.',
                'subjects' => [
                    ['title' => 'Mathematics', 'description' => 'Algebra, geometry and statistics.'],
                    ['title' => 'English', 'description' => 'Literature and academic writing.'],
                ],
            ],
        ];
        return view('pages.program', compact('context'));
    }
}