<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function createStudent(Request $request)
    {
        $request->validate([
            'profile_pic' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'gender' => 'required|string'
        ]);
        $file = $request->file("profile_pic");
        $filename = time() . "_" . $file->getClientOriginalName();
        $file->storeAs("uploads", $filename, "public");
        Student::create([
            "profile_pic" => $filename,
            "name" => $request->name,
            "age" => $request->age,
            "gender" => $request->gender
        ]);
        return redirect(route("showAllStudents"));
    }
    public function showAllStudents()
    {
        $students = Student::all();
        return view("admin.students.read", compact("students"));
    }
    public function deleteStudent($id)
    {
        $std = Student::findOrFail($id);
        if ($std->profile_pic && Storage::disk('public')->exists('uploads/' . $std->profile_pic)) {
            Storage::disk("public")->delete('uploads/' . $std->profile_pic);
        }
        $std->delete();
        return redirect(route("showAllStudents"));
    }
    public function editStudent($id)
    {
        $student = Student::findOrFail($id);
        return view("admin.students.update", compact("student"));
    }
    public function updateStudent(Request $request)
    {
        $std = Student::findOrFail($request->id);
        $studentimage = "";
        if (isset($request->profile_pic)) {
            $file = $request->file("profile_pic");
            $studentimage = time() . "_" . $file->getClientOriginalName();
            $file->storeAs("uploads", $studentimage, "public");
            if ($std->profile_pic && Storage::disk('public')->exists('uploads/' . $std->profile_pic)) {
                Storage::disk("public")->delete('uploads/' . $std->profile_pic);
            }
        } else {
            $studentimage = $std->profile_pic;
        }

        $std->update([
            "profile_pic" => $studentimage,
            "name" => $request->name,
            "age" => $request->age,
            "gender" => $request->gender
        ]);
        return redirect(route("showAllStudents"));
    }
}
