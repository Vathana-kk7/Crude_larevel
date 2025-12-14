<?php

use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get("/",[StudentController::class,"index"]);
Route::get("/addstudent",[StudentController::class,"create"]);
Route::post("/store",[StudentController::class,"store"]);
Route::get("/show/{id}",[StudentController::class,"show"]);
Route::get("/destroy/{id}",[StudentController::class,"destroy"]);
Route::get("/edite/{id}",[StudentController::class,"edit"])->name("student.edit");
Route::put('/update/{id}', [StudentController::class, 'update'])->name('student.update');
Route::fallback(function(){
    return "<h1>Page Not Founde 404</h1>";
});
