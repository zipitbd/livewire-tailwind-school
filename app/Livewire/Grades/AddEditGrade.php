<?php

namespace App\Livewire\Grades;

use Livewire\Component;
use Livewire\Attributes\Title;

use App\Models\Grade;
use App\Models\Student;

use Masmerise\Toaster\Toaster;

#[Title('Add or Edit Grade')]
class AddEditGrade extends Component
{
    public $id = "", $name = "";

    public function mount($id = null)
    {
        $this->id = $id;

        if($this->id != null)
        {
            $grade = Grade::find($this->id);

            $this->name = $grade->name;
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required | string'
        ]);

        if($this->id != null)
        {
            Grade::find($this->id)->update([
                'name' => $this->name
            ]);

            $message = 'Grade added successfully!';
        }
        else
        {
            Grade::create([
                'name' => $this->name
            ]);

            $message = 'Grade updated successfully!';
        }

        $this->reset();

        Toaster::success($message);

        return redirect()->route('grade.index');
    }
    
    public function render()
    {
        return view('livewire.grades.add-edit-grade');
    }
}
