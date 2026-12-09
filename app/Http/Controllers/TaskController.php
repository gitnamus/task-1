<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
     public function index()
    {

		$tasks = [
		        [
		            'id' => 1,
		            'title' => 'Learn Laravel Routing',
		            'status' => 'Completed'
		        ],
		        [
		            'id' => 2,
		            'title' => 'Understand Controllers',
		            'status' => 'In Progress'
		        ],
		        [
		            'id' => 3,
		            'title' => 'Learn Blade Templates',
		            'status' => 'Pending'
		        ],
		    ];

		   return view('tasks.index', compact('tasks'));

    }

    public function show(string $id)
    {
        return "Viewing task ID: {$id}";
    }
}
