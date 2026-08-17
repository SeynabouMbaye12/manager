<?php

class FournisseurRepository{
    public function getAllFournisseur(){
         $db = Database::getConnexion();
        $sql ="SELECT f.nomentreprise,f.telephone,f.adresse ,f.email,c.nom,c.prenom
               FROM fournisseur f,client c
               WHERE f.client_id = c.id ;";

        return query($db,$sql,false);

        $db = null;
    }


    public function insertFournisseur(){
        $db = Database::getConnexion();
        $sql = " INSERT INTO fournisseur(nomentreprise,telephone,adresse ,email,nom,prenom)
                 VALUES
                 (:nomentreprise,:telephone,:adresse ,:email,:nom,:prenom)";

        $stmt = $db->prepare($sql);
         $stmt->execute([

        ':nomentreprise' => $fournisseur->nomentreprise,
        ':telephone' => $fournisseur->telephone,
        ':adresse ' => $fournisseur->adresse ,
        ':email'=>$fournisseur->email,
        ':nom'=>$fournisseur->nom,
        ':prenom'=>$fournisseur->prenom
    
    ]);
    
    }


}