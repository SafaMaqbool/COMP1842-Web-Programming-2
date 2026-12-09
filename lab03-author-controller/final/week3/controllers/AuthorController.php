<?php

class AuthorController {
    public function __construct(private DatabaseTable $authorsTable) {

    }

    public function registrationForm(){
        return[
            'template' => 'register.html.php',
            'title' => 'Register an account'
        ];
    }

    public function success(){
        return['template' => 'registersuccess.html.php',
        'title' => 'Registation Successful'];
    }
}
