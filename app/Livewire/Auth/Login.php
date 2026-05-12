<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class Login extends Component
{
    public $email;
    public $password;

          protected $rules = [
 'email'=> 'required|email',
  'password' => 'required'
          ];

             protected $messages = [
                 'email.required'=> 'campo email obrigatorio',
                 'email.email' => 'formato de email incorreto',
                 'password.required' => 'campo senha obrigatorio' 
             ];

             


    public function login(){
 $this->validate();

 
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
