<?php

class ClientRepository{
    public function getAllClient(){
        $db = connexionDB();
        $sql =" SELECT * FROM client";

        return query($db,$sql,false);

        $db = null;
    }

    public function insertClient(){
        $db = connexionDB();
        $sql = " INSERT INTO client(id,nom,prenom,montant,telephone,email)
        VALUES
        (1,'mbaye','awa',20000,'774438925','awa@gmail.com'),";
    }

}