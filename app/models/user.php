<?php
// app/models/user.php

class Utilisateur {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function inscrire($nom, $email, $mot_de_passe){
        $stmt = $this->pdo->prepare("SELECT id FROM utilisateurs WHERE email=?");
        $stmt->execute([$email]);
        if($stmt->fetch()) return false;
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO utilisateurs (nom,email,mot_de_passe) VALUES (?,?,?)");
        $stmt->execute([$nom,$email,$hash]);
        return true;
    }

    public function connecter($email,$mot_de_passe){
        $stmt=$this->pdo->prepare("SELECT id,mot_de_passe FROM utilisateurs WHERE email=?");
        $stmt->execute([$email]);
        $user=$stmt->fetch();
        if($user && password_verify($mot_de_passe,$user['mot_de_passe'])){
            $_SESSION['utilisateur_id']=$user['id'];
            return true;
        }
        return false;
    }
}
