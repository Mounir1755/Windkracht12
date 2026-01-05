<?php
    // include de database config/connection bestand
    include_once '../app/config/config.php';

    // Maak een nieuwe instantie van de Database-klasse
    $db = new Database();
    $pdo = $db->getConnection(); // Haal de PDO-verbinding op via de getter-methode
    

    // Lessen ophalen
    $sql_lessen = "SELECT
                      lessen.Id AS LesId,
                      lessen.Naam AS LesNaam,
                      lessen.Duur,
                      lessen.Dagen,
                      lessen.Prijs,
                      lessen.MaxAantalPersonen,
                      locaties.Naam AS LocatieNaam
                   FROM lessen
                   JOIN locaties ON lessen.LocatieId = locaties.Id
                   WHERE lessen.IsActief = 1";
    
    $statement_lessen = $pdo->prepare($sql_lessen);
    $statement_lessen->execute();
    $result_lessen = $statement_lessen->fetchAll(PDO::FETCH_OBJ);


    // Locaties ophalen
    $sql_locaties = "SELECT
                         locaties.Id
                        ,locaties.Naam
                        FROM locaties
                        WHERE IsActief = 1";

    // Prepare and execute the second statement
    $statement_locaties = $pdo->prepare($sql_locaties);
    $statement_locaties->execute();
    $result_locaties = $statement_locaties->fetchAll(PDO::FETCH_OBJ);

?>