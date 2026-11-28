<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $student = student::get();
         return view ('student.index',compact('student'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view ('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
              $image= time().'.'.$request->image->extension();
               $request->image->move(public_path('uploads'),$image);

              $student = new student ();

               $student->name=$request->name;
                $student->rol_no=$request->rol_no;
                 $student->email=$request->email;
                  $student->rejistation_date=$request->rejistation_date;
                     $student->class=$request->class;
                        $student->gender=$request->gender;
                          $student->blood=$request->blood;
                           $student->image=$image;

                             $student ->save(); 

                          return redirect()->route('student.create')
    ->with('success', 'Student Saved Successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        //
    }
}
