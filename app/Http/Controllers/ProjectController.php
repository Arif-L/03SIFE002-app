<?php

namespace App\Http\Controllers;

use finfo;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    //
    public function show()
    {
        $data = Project::paginate(3);
        return view('pages.project', compact('data'));
    }

    public function show2()
    {
        $data = Project::paginate(3);
        return view('pages.test', compact('data'));
    }

    public function detail($id)
    {
        $data = Project::findOrFail($id);
        return view('pages.detail', compact('data'));
    }
}
