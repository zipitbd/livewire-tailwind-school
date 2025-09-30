<?php

namespace App\Livewire\Students;

use Livewire\Component;
use Livewire\Attributes\Title;

use App\Models\Grade;
use App\Models\Student;

use Masmerise\Toaster\Toaster;

#[Title('Student | Add Student')]
class AddStudent extends Component
{
    public $first_name = '',  $last_name = '', $age = '', $grade = '';
    public $grades = [];

    public function mount()
    {
        $this->grades = Grade::all();
    }

    public function save()
    {
        $this->validate([
            'first_name' => 'required | string',
            'last_name' => 'required | string',
            'age' => 'required | integer',
            'grade' => 'required'
        ]);

        Student::create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'age' => $this->age,
            'grade_id' => $this->grade,
        ]);

        $this->reset();

        Toaster::success('student added successfully!');

        return redirect()->route('student.index');
    }

    public function render()
    {
        return view('livewire.students.add-student');
    }
}
