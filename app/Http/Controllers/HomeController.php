<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $tasks = Task::get();

        return view("home", compact("tasks"));
    }

    public function create(){
        return view("create");
    }

    public function store (Request $request) {
        Task::create([
            "title" => $request->title,
            "description"=> $request->description,
            "status" => "todo"
        ]);

        return redirect("/");
    }

    public function destroy (string $id){
        $task = Task::where("id", $id)->first();
        $task->delete();
        return redirect("/");
    }

    public function edit(string $id) {
        $task = Task::where("id", $id)->first();
        return view("edit", compact("task"));
    }

    public function update(string $id, Request $request){
        $task = Task::where("id", $id)->first();
        $task->update($request->all());
        return redirect("/");
    }
}
