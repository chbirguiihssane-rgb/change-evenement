<?php
// app/models/livre.php

class Livre {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function tousLesLivres(){
        $stmt=$this->pdo->query("
            SELECT l.*, u.nom as proprietaire 
            FROM livres l 
            JOIN utilisateurs u ON u.id = l.id_utilisateur 
            ORDER BY l.date_creation DESC
        ");
        return $stmt->fetchAll();
    }

    public function ajouter($id_utilisateur,$data,$image=null){
        $stmt=$this->pdo->prepare("
            INSERT INTO livres (id_utilisateur,titre,auteur,categorie,etat,type,prix,description,image,localisation)
            VALUES (?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $id_utilisateur,
            $data['titre'],
            $data['auteur'],
            $data['categorie'],
            $data['etat'],
            $data['type'],
            $data['prix'],
            $data['description'],
            $image,
            $data['localisation']
        ]);

        // Ajouter 10 points à l’utilisateur
        $this->ajouterPoints($id_utilisateur, 10);
        return true;
    }

    public function supprimer($idLivre, $idUtilisateur){
        // Supprimer le livre
        $stmt = $this->pdo->prepare("DELETE FROM livres WHERE id = ? AND id_utilisateur = ?");
        $stmt->execute([$idLivre, $idUtilisateur]);

        // Retirer 5 points
        $this->ajouterPoints($idUtilisateur, -5);
        return true;
    }

    private function ajouterPoints($idUtilisateur, $points){
        $stmt = $this->pdo->prepare("UPDATE utilisateurs SET points = points + ? WHERE id = ?");
        $stmt->execute([$points, $idUtilisateur]);
    }
}
