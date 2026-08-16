<?php


class VenteRepository{
    public function getAllVente(){
        $db = connexionDB();
        $sql = "SELECT v.montantversee,p.nomArticle,c.nom
                FROM vente v, produit p ,client c
                WHERE v.Produit_id = p.id AND
               v.client_id = c.id ;";

                return query($db,$sql,false);

              $db = null;
       
           
    } 

 public function inserVente(Vente $vente){
    $db = connexionDB();

    // $sql =   "INSERT INTO vente (Produit_id, montantversee, reglement, client_id)
    //          VALUES
    //          ($vente->Produit_id,$vente->montantversee,$vente->reglement,$vente->client_id),";
    $sql = "INSERT INTO vente
        (Produit_id, montantversee, reglement, client_id)
        VALUES
        (:produit_id, :montantversee, :reglement, :client_id)";

     $stmt = $db->prepare($sql);

    $stmt->execute([
        ':produit_id' => $vente->Produit_id,
        ':montantversee' => $vente->montantversee,
        ':reglement' => $vente->reglement,
        ':client_id' => $vente->client_id
    ]);

} 

}