<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;




Route::get("/", function () {
    return view("admin.index");
});

Route::prefix("student")->group(function () {
    Route::view("/create/form", "admin.students.create")->name("studentform");
    Route::post("/create/submit", [StudentController::class, "createStudent"])->name("createstudent");
    Route::get("/show/all", [StudentController::class, "showAllStudents"]);
    Route::get("/show/all", [StudentController::class, "showAllStudents"])->name("showAllStudents");
    Route::get("/delete/{id}", [StudentController::class, "deleteStudent"])->name("deleteStudent");

    Route::get("/edit/{id}", [StudentController::class, "editStudent"])->name("editStudent");
    Route::post("/update", [StudentController::class, "updateStudent"])->name("updateStudent");
});
