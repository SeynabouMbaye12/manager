<?php

class DetteRepository{
     public function getAllDette(){
        $db = connexionDB();
        $sql = "SELECT d.datecreation,d. montantInitial,d.montantpaye,d.statut,c.nom,c.prenom
                FROM dette d,client c 
                WHERE d.client_id = c.id;";

                 return query($db,$sql,false);
                $db=null;

     }

     public function inserDette(){
        $db = connexionDB();

        $sql = "INSERT INTO dette(id,datecreation,client_id,montantInitial,montantpaye,statut)
                VALUES(2,'2026-03-02',1,15000,0,'nonsolide')";
     }


}