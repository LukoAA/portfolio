<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = [
            [
                'title' => 'To-Do List App',
                'description' => 'A task manager built with Laravel covering full CRUD operations. It taught me Eloquent models, migrations, and the resource controller pattern.',
                'tech' => 'Laravel, Blade, SQLite',
            ],
            [
                'title' => 'Simple Blog',
                'description' => 'A blog application with posts and categories. This project deepened my understanding of database relationships, form validation, and pagination.',
                'tech' => 'Laravel, Blade, MySQL',
            ],
            [
                'title' => 'Personal Portfolio',
                'description' => 'This very website — built from scratch to practice routing, Blade layouts, and a clean Git workflow documented on GitHub.',
                'tech' => 'Laravel, Blade',
            ],
        ];

        return view('projects', ['projects' => $projects]);
    }
}