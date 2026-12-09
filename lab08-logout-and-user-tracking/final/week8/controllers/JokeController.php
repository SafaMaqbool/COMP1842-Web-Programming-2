<?php
class JokeController{
    public function __construct(private DatabaseTable $jokesTable, private DatabaseTable $authorsTable,
    private Authentication $authentication)
    {
    }

    public function list(){
        $result = $this->jokesTable->findAll();
        $jokes = [];
        foreach($result as $joke){
            $author = $this->authorsTable->find('id', $joke['authorid'])[0];
            $jokes[] = [
                'id' => $joke['id'],
                'joketext' => $joke['joketext'],
                'jokedate' => $joke['jokedate'],
                'name' => $author['name'],
                'email' => $author['email'],
                'authorId' => $author['id']
            ];
        }

        $title = 'Joke list';
        $totalJokes = $this->jokesTable->total();

        $user = $this->authentication->getUser();

        return ['template' => 'jokes.html.php',
                'title' => $title,
                'variables' => [
                    'totalJokes' => $totalJokes,
                    'jokes' => $jokes,
                    'userId' => $user['id'] ?? null
                    ]
                ];
    }

    public function home(){
        $title = 'Internet Joke Database';
        return ['template' => 'home.html.php', 'title' => $title];
    }

    public function delete(){
        $this->jokesTable->delete('id', $_POST['id']);
        header('location: index.php?controller=joke&action=list');

    }

    public function edit(){
        if(!$this->authentication->isLoggedIn()){
            return ['template' => 'error.html.php',
            'title' => 'You are not authorised to view this page'];
        }
        else{
            if (isset($_POST['joke'])){
                $author = $this->authentication->getUser();
                $joke = $_POST['joke'];
                $joke['jokedate'] = date('Y-m-d');
                $joke['authorId'] = $author['id'];

                $this->jokesTable->save($joke);

                header('location: index.php?controller=joke&action=list');

            } else{
                if (isset($_GET['id'])){
                    $joke = $this->jokesTable->find('id', $_GET['id'])[0] ?? null;
                }
                else{
                    $joke = null;
                }
                $user = $this->authentication->getUser();
                $title = 'Edit Joke';

                return ['template' => 'editjoke.html.php',
                    'title' => $title,
                    'variables' => [
                    'joke' => $joke,
                    'userId' => $user['id'] ?? null,
                    'authorId' => $joke['authorid'] ?? null
                    ]
                ];
            }
        }
    }
}
