<?php

namespace App\Livewire\Grades;

use Livewire\Component;
use App\Models\Grade;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;

use Masmerise\Toaster\Toaster;

#[Title('Grade | List')]
class GradeList extends Component
{
    public $grades = [];

    public function mount()
    {
        $this->grades = Grade::all();
    }

    public function gradeDelete($id)
    {
        $this->dispatch("confirm", id: $id);
    }

    #[On('delete')]
    public function delete($id)
    {
        Grade::find($id)->delete();

        $this->students = Grade::all();

        Toaster::error('Grade has been deleted successfully!'); // error | info | warning | success
        //$this->dispatch("confirmation");
    }

    public function render()
    {
        return view('livewire.grades.grade-list');
    }
}
