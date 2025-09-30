<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Material;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index()
    {
        try {
            $students = Student::with('parent')->get();
            $materials = Material::with('teacher')->latest()->get();
            $teachers = Teacher::all();
            
            return view('teacher.index', compact('students', 'materials', 'teachers'));
        } catch (\Exception $e) {
            $students = collect();
            $materials = collect();
            $teachers = collect();
            return view('teacher.index', compact('students', 'materials', 'teachers'));
        }
    }
    
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dni' => 'required|string|max:8|unique:students,dni',
            'grade' => 'required|string',
            'level' => 'required|string',
            'parent_id' => 'nullable|exists:parents,id',
        ]);
        
        try {
            Student::create($validated);
            return redirect()->route('teacher.index')->with('success', 'Alumno registrado exitosamente');
        } catch (\Exception $e) {
            return redirect()->route('teacher.index')->with('error', 'Error al registrar el alumno. Inténtalo de nuevo.');
        }
    }
    
    public function storeMaterial(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|file|max:10240',
            'grade' => 'required|string',
        ]);
        
        try {
            $filePath = null;
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('materials', 'public');
            }
            
            Material::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'file_path' => $filePath,
                'grade' => $validated['grade'],
                'teacher_id' => 1, // En un sistema real, esto vendría de la sesión del usuario
            ]);
            
            return redirect()->route('teacher.index')->with('success', 'Material subido exitosamente');
        } catch (\Exception $e) {
            return redirect()->route('teacher.index')->with('error', 'Error al subir el material. Inténtalo de nuevo.');
        }
    }
}