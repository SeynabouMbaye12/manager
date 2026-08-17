<?php

class ClientRepository{
    public function getAllClient(){
         $db = Database::getConnexion();
        $sql =" SELECT * FROM client";

        return query($db,$sql,false);

        $db = null;
    }

    public function insertClient(){
        $db = Database::getConnexion();
        $sql = " INSERT INTO client(nom,prenom,montant,telephone,email)
                VALUES
                (:nom,:prenom,:montant,:telephone,:email),";
   
         $stmt = $db->prepare($sql);
            
         $stmt->execute([
         ':nomArticle' => $client->nomArticle,
         ':prenom' => $client->prix,
         ':montant' => $client->stockInitial,
         ':telephone'=>$Client->telephone,
         ':email'=>$client->email
         
        ]);



     }
    
}
