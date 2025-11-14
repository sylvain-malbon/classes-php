<?php

class User
{
    private $id;
    public $login;
    public $password;
    public $email;
    public $firstname;
    public $lastname;
    private $mysqli;

    public function __construct()
    {
        $this->mysqli = new mysqli("localhost", "root", "", "classes");
        if ($this->mysqli->connect_error) {
            die("Erreur connexion : " . $this->mysqli->connect_error);
        }
    }

    public function register($login, $password, $email, $firstname, $lastname)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->mysqli->prepare("INSERT INTO utilisateurs (login, password, email, firstname, lastname) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $login, $hash, $email, $firstname, $lastname);
        $stmt->execute();

        $this->id = $stmt->insert_id;
        $this->login = $login;
        $this->password = $hash;
        $this->email = $email;
        $this->firstname = $firstname;
        $this->lastname = $lastname;

        return $this->getAllInfos();
    }

    public function connect($login, $password)
    {
        $stmt = $this->mysqli->prepare("SELECT * FROM utilisateurs WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $this->id = $user['id'];
            $this->login = $user['login'];
            $this->password = $user['password'];
            $this->email = $user['email'];
            $this->firstname = $user['firstname'];
            $this->lastname = $user['lastname'];

            $_SESSION['user_id'] = $this->id;
            return true;
        }
        return false;
    }

    public function disconnect()
    {
        session_unset();
        session_destroy();
    }

    public function delete()
    {
        if ($this->id) {
            $stmt = $this->mysqli->prepare("DELETE FROM utilisateurs WHERE id = ?");
            $stmt->bind_param("i", $this->id);
            $stmt->execute();
            $this->disconnect();
        }
    }

    public function update($login, $password, $email, $firstname, $lastname)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->mysqli->prepare("UPDATE utilisateurs SET login=?, password=?, email=?, firstname=?, lastname=? WHERE id=?");
        $stmt->bind_param("sssssi", $login, $hash, $email, $firstname, $lastname, $this->id);
        $stmt->execute();

        $this->login = $login;
        $this->password = $hash;
        $this->email = $email;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
    }

    public function isConnected()
    {
        return isset($_SESSION['user_id']);
    }

    public function getAllInfos()
    {
        return [
            'id' => $this->id,
            'login' => $this->login,
            'email' => $this->email,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname
        ];
    }

    public function getLogin()
    {
        return $this->login;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getFirstname()
    {
        return $this->firstname;
    }

    public function getLastname()
    {
        return $this->lastname;
    }
}
