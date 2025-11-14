<!--
Etape 01 : Classe avec Mysqli

Dans PhpMyadmin créez une base de données nommée “classes”.
Dans cette base de données, créez une table nommée “utilisateurs” qui contient les
champs suivants :
● id
● login
● password
● email
● firstname
● lastname

Créez un fichier nommé “User.php”. 
Dans ce fichier, créez une classe “User” qui
contient les attributs suivants :
● private $id
● public $login
● public $email
● public $firstname
● public $lastname

(suite dans le PDF)
-->

<?php

class User {
private $id;
public $login;
private $password;
public $email;
public $firstname;
public $lastname;
private $mysqli;

 // Constructeur
    public function __construct($host="localhost", $user="root", $pass="", $dbname="classes") {
        $this->mysqli = new mysqli($host, $user, $pass, $dbname);
    }

    
public function __construct() {
$this->mysqli = new mysqli($host, $user, $pass, $dbname);
}

/* à faire plus tard avec modèle */
public function register($login, $password,
$email, $firstname, $lastname) {

}

public function connect($login, $password) {}

public function disconnect() {}

public function delete() {}

public function ubdapte($login, $password,
$email, $firstname, $lastname) {}

public function isConnected() {
    if (isset($_SESSION) && !empty($_SESSION)){
    return true;
    } else {
     return false;
    }
}

public function GetAllInfos() {
return [
'login' => $this->login,
'password' => $this->password,
'email' => $this->email,
'firstname' => $this->firstname,
'lastname' => $this->lastname,
]
}

public function GetLogin() {
    return $this->login;
}

public function GetEmail() {
    return $this->email;
}

public function GetFirstname() {
    return $this->firstname;
}

public function GetLastname() {
    return $this->lastname;
}

}