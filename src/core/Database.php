<?php


class Database {

    // Variable pour garder la connexion. Au début elle est vide
    private static $connexion = null; 

    // Fonction pour avoir la connexion
    public static function getConnexion() {
        
        // Si la connexion n'existe pas encore
        if ($connexion == null) {
            
            // Alors on la crée 1 seule fois
            try {
                $connexion = new PDO("pgsql:host=localhost;dbname=MANAGER;charset=utf8", "postgres", "DUCHE");
                $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
            } catch(PDOException $e) {
                echo "Erreur : " . $e->getMessage();
            }
        }
        
        // On renvoie la connexion. Que ce soit la nouvelle ou l'ancienne
        return $connexion;
    }
}

   


