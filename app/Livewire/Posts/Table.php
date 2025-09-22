<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Table extends Component
{
    public $post;

    public function mount()
    {
        $this->post = Post::all();
    }

    public function render()
    {
        return view('livewire.posts.table');
    }
}
