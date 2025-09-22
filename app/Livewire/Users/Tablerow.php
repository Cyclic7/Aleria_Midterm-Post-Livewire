<?php

namespace App\Livewire\Users;

use Livewire\Component;

class Tablerow extends Component
{
    public $user;
    public function archive()
    {
        $this->user->update (['is_archived' => true]);
    }
}
