<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data=Student::all();
        return view("table",compact("data"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("addstudent");

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //for store new data to database
        // check input emty or not if input not dont add succed
        $request->validate([
            "name"=>["required","string"],
            "subject"=>["required","string"]
        ]);

        $insert=Student::create([
            "name"=>request("name"),
            "subject"=>request("subject")
        ]);
        if($insert){
            return redirect("/")->with("message","Student added successfully");
        }else{
            return redirect("/addstudent")->with("message","Failed to add student");
        }



    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $select=Student::find($id);
        return view("/preview",compact("select"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $edite=Student::find($id);
        return view("/editstudent",compact("edite"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            "name" => ["required","string"],
            "subject" => ["required","string"]
        ]);

        $update = Student::where("id",$id)->update([
            "name" => $request->name,
            "subject" => $request->subject
        ]);

        if($update){
            return redirect("/")->with("success","Student updated successfully");
        } else {
            return redirect()->route("student.edit", ["id"=>$id])->with("error","Failed to update student");
        }
    }


    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
    {
        $remove = Student::destroy($id);
        if ($remove) {
            return redirect("/")
                ->with('success', 'Student removed successfully');
        }

        return redirect("/")
            ->with('error', 'Delete failed');
    }

}
