<?php

class ProduitRepository{
    public function getAllProduit(){
         $db = Database::getConnexion();
        $sql =" SELECT * FROM Produits";

        return query($db,$sql,false);

        $db = null;
    }


    public function insertProduit(){
        $db = Database::getConnexion();
        $sql = " INSERT INTO Produit(nomArticle,prix,stockInitial) 
                VALUES
                (:nomArticle,:prix,:stockInitial),";

        $stmt = $db->prepare($sql);
            
        
         $stmt->execute([
        ':nomArticle' => $Produit->nomArticle,
        ':prix' => $Produit->prix,
        ':stockInitial' => $Produit->stockInitial,
         
        ]);
    
    
    }


}