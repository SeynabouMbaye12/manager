<?php

class ApprovionnementRepository{
    public function getApprovisionnement(){
        $db = connexionDB();
        $sql = "SELECT a.refBL,a.date,a.montantlot,f.nomentreprise
               FROM approvisionnements a, fournisseur f
               WHERE a.fournisseur_id = f.id;";
    }

    public function insertApprovisionnements(){
        $db = connexionDB();
        $sql = "INSERT INTO  Approvisionnements( id,refBL,date ,fournisseur_id,montantlot)
                VALUES
               ($Approvisionnements),";

                return query($db,$sql,false);
                 $db = null;
    }
}