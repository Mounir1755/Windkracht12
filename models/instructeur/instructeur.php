<?php
    // ik heb alle commentaar zelf geschreven in de admin controller ik heb ai toen gevraagd om mijn schrijf stijl te analyseren
    // en te analyseren waar ik commentaar meestal plaats.

    // ik heb daarna gevraagd aan ai of het de commentaar voor mij kan toevoegen in mijn stijl
    // dat het ik gedaan om mij tijd te besparen anders zou ik alles zelf moeten typen
    // en dit zou mij heel veel tijd kosten.

    // hoop dat je het een beetje begrijpt :)


    // Configuratiebestand inladen (voor database verbinding)
    require_once __DIR__ . '/../../app/config/config.php';

    class instructeur {
        private $db;

        public function __construct() {
            // Start een nieuwe databaseconnectie via je eigen Database klasse
            $this->db = new Database();
        }

        // Zoekt instructeur op basis van e-mailadres
        public function zoekinstructeurEmail($emailadres) {
            // Bereid de SQL-query voor met een parameter
            $this->db->query('SELECT * FROM instructeur_acc WHERE emailadres = :emailadres');
            $this->db->bind(':emailadres', $emailadres);
            
            // Haalt één rij op
            $row = $this->db->single();

            // Controleer of er een resultaat is gevonden
            if ($this->db->rowCount() > 0) {
                return $row;
            } else {
                return false;
            }
        }

        // Inloggen op basis van e-mail + wachtwoord
        public function inloggen($emailadres, $wachtwoord) {
            $row = $this->zoekinstructeurEmail($emailadres);
            if ($row == false) return false;

            $hashedPassword = $row->wachtwoord;

            // Vergelijk ingevoerd wachtwoord met gehashte waarde
            if (password_verify($wachtwoord, $hashedPassword)) {
                return true;
            } else {
                return false;
            }
        }

        // Profielgegevens bijwerken voor ingelogde instructeur
        public function gegevens_aanvullen($data) {
            $this->db->query('UPDATE instructeur_acc 
                SET naam = :naam, 
                    geboortedatum = :geboortedatum, 
                    telefoonnummer = :telefoonnummer, 
                    woonplaats = :woonplaats, 
                    adres = :adres 
                WHERE Id = :id');

            // Bind de waarden aan de query
            $this->db->bind(':naam', $data['naam']);
            $this->db->bind(':geboortedatum', $data['geboortedatum']);
            $this->db->bind(':telefoonnummer', $data['telefoonnummer']);
            $this->db->bind(':woonplaats', $data['woonplaats']);
            $this->db->bind(':adres', $data['adres']);
            $this->db->bind(':id', $_SESSION['instructeur_id']);

            return $this->db->execute();
        }

        // Haalt alle reserveringen op voor deze instructeur
        public function reserveringenOphalen($instructeurId) {
            $this->db->query(
                "SELECT r.datum_reservering,
                        r.tijd_reservering,
                        r.les_status AS status,
                        r.duo_naam,
                        r.betaald, 
                        l.Naam AS lesnaam, 
                        l.Duur, 
                        l.Prijs, 
                        loc.Naam AS locatie, 
                        instr.naam AS instructeur,
                        k.naam AS klant_naam
                 FROM reserveringen r
                 JOIN lessen l ON r.les_id = l.Id
                 JOIN locaties loc ON r.locatie_id = loc.Id
                 JOIN instructeur_acc instr ON r.instructeur_id = instr.Id
                 JOIN klant_acc k ON r.klant_id = k.Id
                 WHERE r.instructeur_id = :instructeur_id
                 ORDER BY r.datum_reservering ASC"
            );

            $this->db->bind(':instructeur_id', $instructeurId);
            return $this->db->resultSet();
        }

        // Ophalen van alle klanten
        public function klantenOphalen() {
            $this->db->query("SELECT * FROM klant_acc");
            return $this->db->resultSet();
        }

        // Geeft ruwe toegang tot databaseconnectie, handig voor uitzonderlijke gevallen
        public function getDbConnection() {
            return $this->db->getConnection();
        }
    }
?>
