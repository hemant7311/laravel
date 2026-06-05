<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        try {

            $request->validate([
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'name' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);

            $imageName = null;

            if($request->hasFile('image'))
            {
                $image = $request->file('image');

                $fileName = pathinfo( $image->getClientOriginalName(),PATHINFO_FILENAME);

                $imageName = $fileName.time() .'.' .$image->getClientOriginalExtension();

                $image->move(public_path('images'), $imageName
                );
            }

            Student::create([
                'image' => $imageName,
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);

            return redirect()
                ->route('students')
                ->with('success', 'Data Saved Successfully');

        } catch (\Exception $e) {

            dd($e->getMessage());

        }
    }

    public function show()
    {
        $students = Student::all();

        return view('hello', compact('students'));
    }

    public function delete($id)
    {
        try {

            $student = Student::findOrFail($id);

            $student->delete();

            return redirect()
                ->route('students')
                ->with('success', 'Data Deleted Successfully');

        } catch (\Exception $e) {

            dd($e->getMessage());

        }
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('update', compact('student'));
    }

    public function update(Request $request, $id)
    {
        try {

            $request->validate([
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'name' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);

            $student = Student::findOrFail($id);

            $imageName = $student->image;

            if($request->hasFile('image'))
            {
                $image = $request->file('image');

                $fileName = pathinfo(
                    $image->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $imageName =
                    $fileName .
                    time() .
                    '.' .
                    $image->getClientOriginalExtension();

                $image->move(
                    public_path('images'),
                    $imageName
                );
            }

            $student->update([
                'image' => $imageName,
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);

            return redirect()
                ->route('students')
                ->with('success', 'Data Updated Successfully');

        } catch (\Exception $e) {

            dd($e->getMessage());

        }
    }
}