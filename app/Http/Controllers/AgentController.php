<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Team;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::with('team')->get();
        return view('agents.index', compact('agents'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('agents.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:agents,email',
            'phone' => 'required',
            'team_id' => 'required'
        ]);

        Agent::create($request->all());
        return redirect()->route('agents.index')->with('success','Agent Created');
    }

    public function show(Agent $agent)
    {
        return view('agents.show', compact('agent'));
    }

    public function edit(Agent $agent)
    {
        $teams = Team::all();
        return view('agents.edit', compact('agent','teams'));
    }

    public function update(Request $request, Agent $agent)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:agents,email,'.$agent->id,
            'phone' => 'required',
            'team_id' => 'required'
        ]);

        $agent->update($request->all());
        return redirect()->route('agents.index')->with('success','Agent Updated');
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('agents.index')->with('success','Agent Deleted');
    }
}
