<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::all();
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_from' => 'required|date',
            'is_active' => 'boolean'
        ]);

        Group::create([
            'title' => $request->title,
            'start_from' => $request->start_from,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('groups.index')->with('success', 'Группа успешно создана!');
    }

    public function show(Group $group)
    {
        $students = $group->students;
        return view('groups.show', compact('group', 'students'));
    }
}