<?php
class Login {
public function __construct(private Authentication $authentication) {
}
    public function login() {
        return ['template' => 'LoginForm.html.php',
                'title' => 'Log in'
                ];
    }

    public function loginSubmit(){
        $success = $this->authentication->login($_POST['email'], $_POST['password']);

        if ($success){
            $author = $this->authentication->getUser();
            return['template' => 'LoginSuccess.html.php',
            'title' => 'Login Successful',
            'variables' =>[
            'author' => $author['name']
            ]];
        }
        else {
            return['template' => 'LoginForm.html.php',
            'title'=> 'Log in',
            'variables' =>[
                'errorMessage' => true
            ]
            ];
        }
    }
    public function logout() {
        $this->authentication->logout();
        header('location: index.php');
    }
}
