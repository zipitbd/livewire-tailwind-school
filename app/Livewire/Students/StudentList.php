<?php

namespace App\Livewire\Students;

use Livewire\Component;

use App\Models\Student;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;

use Masmerise\Toaster\Toaster;

#[Title('Student | Student List')]
class StudentList extends Component
{
    public $students = [];

    public function mount()
    {
        $this->students = Student::with('grade')->get();
    }

    public function studentDelete($id)
    {
        $this->dispatch("confirm", id: $id);
    }

    #[On('delete')]
    public function delete($id)
    {
        Student::find($id)->delete();

        $this->students = Student::all();

        Toaster::error('Student has been deleted successfully!'); // error | info | warning | success
        //$this->dispatch("confirmation");
    }

    public function render()
    {
        return view('livewire.students.student-list');
    }
}
