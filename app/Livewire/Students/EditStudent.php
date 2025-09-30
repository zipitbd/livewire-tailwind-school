<?php

namespace App\Livewire\Students;

use Livewire\Component;
use Livewire\Attributes\Title;

use App\Models\Grade;
use App\Models\Student;

use Masmerise\Toaster\Toaster;

#[Title('Student | Edit Student')]
class EditStudent extends Component
{
    public $first_name = '',  $last_name = '', $age = '', $grade = '';
    public $grades = [];
    public $id = "";

    public function mount($id)
    {
        $this->id = $id;
        $student = Student::find($id);
        //dd($student);
        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->age = $student->age;
        $this->grade = $student->grade_id;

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

        Student::find($this->id)->update([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'age' => $this->age,
            'grade_id' => $this->grade,
        ]);

        $this->reset();

        Toaster::success('student updated successfully!');

        return redirect()->route('student.index');
    }

    public function render()
    {
        return view('livewire.students.edit-student');
    }
}
