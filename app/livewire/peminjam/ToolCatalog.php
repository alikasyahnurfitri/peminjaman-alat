<?php

namespace App\Livewire\Peminjam;

use Livewire\Component;
use App\Models\Tool;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class ToolCatalog extends Component
{
    public $search = '';

    public function borrow($toolId)
    {
        $tool = Tool::find($toolId);
        
        if ($tool->stock > 0) {
            Loan::create([
                'user_id' => Auth::id(),
                'tool_id' => $toolId,
                'borrow_date' => now(),
                'status' => 'pending',
            ]);

            $tool->decrement('stock');
            session()->flash('message', 'Berhasil diajukan! Menunggu persetujuan petugas.');
        } else {
            session()->flash('error', 'Stok habis.');
        }
    }

    public function render()
    {
        return view('livewire.peminjam.tool-catalog', [
            'tools' => Tool::where('name', 'like', '%'.$this->search.'%')->get()
        ]);
    }
}