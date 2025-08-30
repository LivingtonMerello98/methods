<?php
//user.php
class User {
    private $logged = false;
    private $username = "";
    private $nome = "";
    private $cognome = "";
    private $role ="";
    private $id ="";

    public function login($user, $pass) {
        require(__DIR__ . '/../db.php');

        $query = "SELECT id,nome, cognome, type FROM `user` WHERE user = '$user' AND password = '$pass'";
        $result = $mysqli->query($query);

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $this->logged = true;
            $this->username = $user;
            $this->nome = $row['nome'];
            $this->cognome = $row['cognome'];
            $this->role = $row['type'];
            $this ->id = $row['id'] ;
            return true;
        }

        return false;
    }

    public function isLogged() {
        return $this->logged;
    }

    public function getUsername() {
        return $this->username;
    }

    public function getNomeCompleto() {
        return $this->nome . ' ' . $this->cognome;
    }

    public function logout() {
        $this->logged = false;
        $this->username = "";
        $this->nome = "";
        $this->cognome = "";
    }

    public function get_role(){
        return $this->role;
    }
    public function get_id() {
        return $this->id;
    }

}
?>