<?php
    // ik heb alle commentaar zelf geschreven in de admin controller ik heb ai toen gevraagd om mijn schrijf stijl te analyseren
    // en te analyseren waar ik commentaar meestal plaats.

    // ik heb daarna gevraagd aan ai of het de commentaar voor mij kan toevoegen in mijn stijl
    // dat het ik gedaan om mij tijd te besparen anders zou ik alles zelf moeten typen
    // en dit zou mij heel veel tijd kosten.

    // hoop dat je het een beetje begrijpt :)


    require_once __DIR__ . '/../../app/config/config.php';

    class klant {
        private $db;

        public function __construct() {
            $this->db = new Database();
        }
        
        //Ik heb dit online gevonden en het werkt, maar ik weet niet wat dit doet en hoe het werkt dus aub geen vragen stellen :D
        //Functie om klantgegevens op te halen via e-mailadres (handig bij login e.d.)
        public function zoekKlantEmail($emailadres) {
            $this->db->query('SELECT * FROM klant_acc WHERE emailadres = :emailadres');
            $this->db->bind(':emailadres', $emailadres);
        
            $row = $this->db->single();
        
            if ($this->db->rowCount() > 0) {
                return $row; // Retourneer de gegevens van de gebruiker
            } else {
                return false; // E-mailadres bestaat niet
            }
        }

        //registreren van de klant in de database
        public function registreren($data) {
            $this->db->query('INSERT INTO klant_acc (emailadres, wachtwoord, DatumAangemaakt, DatumGewijzigd) VALUES (:emailadres, :wachtwoord, SYSDATE(6), SYSDATE(6))');
            $this->db->bind(':emailadres', $data['emailadres']);
            $this->db->bind(':wachtwoord', $data['wachtwoord']);
        
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }

        //inloggen van de klant via e-mailadres + wachtwoord
        public function inloggen($emailadres, $wachtwoord) {
            $row = $this->zoekKlantEmail($emailadres);
            if($row == false) return false; //email niet gevonden

            $hashedPassword = $row->wachtwoord;
            if (password_verify($wachtwoord, $hashedPassword)) {
                return true; // Password is correct
            } else {
                return false; // Password is incorrect
            }
        }

        //klantgegevens aanvullen na registratie
        public function gegevens_aanvullen($data) {
            $this->db->query('UPDATE klant_acc SET naam = :naam, geboortedatum = :geboortedatum, telefoonnummer = :telefoonnummer, woonplaats = :woonplaats, adres = :adres WHERE Id = :id');
            $this->db->bind(':naam', $data['naam']);
            $this->db->bind(':geboortedatum', $data['geboortedatum']);
            $this->db->bind(':telefoonnummer', $data['telefoonnummer']);
            $this->db->bind(':woonplaats', $data['woonplaats']);
            $this->db->bind(':adres', $data['adres']);
            $this->db->bind(':id', $_SESSION['klant_id']); //gebruik ID uit sessie, dus klant moet wel ingelogd zijn

            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }

        //haalt alle reserveringen van de klant op
        public function reserveringenOphalen($klantId) {
            $this->db->query(
                "SELECT r.Id,
                        r.datum_reservering,
                        r.tijd_reservering,
                        r.les_status 
                    AS status,
                        r.duo_naam,
                        r.betaald, 
                        l.Naam
                    AS  
                        lesnaam, 
                        l.Duur, 
                        l.Prijs, 
                        loc.Naam 
                    AS  
                        locatie, 
                        instr.naam 
                    AS 
                        instructeur
                 FROM reserveringen r
                 JOIN lessen l ON r.les_id = l.Id
                 JOIN locaties loc ON r.locatie_id = loc.Id
                 JOIN instructeur_acc instr ON r.instructeur_id = instr.Id
                 WHERE r.klant_id = :klant_id
                 ORDER BY r.datum_reservering ASC"
            );
            $this->db->bind(':klant_id', $klantId);
            return $this->db->resultSet();
        }

        //reserveringen ophalen van klant, met filter op betaald/ongeboekt
        public function filterReserveringenBetaald($klantId, $betaald) {
            $this->db->query(
                "SELECT r.datum_reservering,
                        r.les_status
                    AS status,
                        r.betaald, 
                        l.Naam 
                    AS 
                        lesnaam, 
                        l.Duur, 
                        l.Prijs, 
                        loc.Naam 
                    AS 
                        locatie, 
                        instr.naam 
                    AS 
                        instructeur
                 FROM reserveringen r
                 JOIN lessen l ON r.les_id = l.Id
                 JOIN locaties loc ON r.locatie_id = loc.Id
                 JOIN instructeur_acc instr ON r.instructeur_id = instr.Id
                 WHERE r.klant_id = :klant_id AND r.betaald = :betaald
                 ORDER BY r.datum_reservering ASC"
            );
            $this->db->bind(':klant_id', $klantId);
            $this->db->bind(':betaald', $betaald, PDO::PARAM_INT);
            return $this->db->resultSet();
        }
        
        //maakt een nieuwe reservering aan voor de klant (incl. duo als nodig)
        public function reservering_maken($data){
            $this->db->query(
                "INSERT INTO reserveringen
                 (klant_id, duo_naam, duo_geboortedatum, duo_telefoonnummer, les_id, locatie_id, datum_reservering, tijd_reservering, totaal_bedrag, DatumAangemaakt, DatumGewijzigd)
                 VALUES
                 (:klant_id, :duo_naam, :duo_geboortedatum, :duo_telefoonnummer, :les_id, :locatie_id, :datum_reservering, :tijd_reservering, :totaal_bedrag, SYSDATE(6), SYSDATE(6))"
            );
        
            $this->db->bind(':klant_id', $data['klant_id']);
            $this->db->bind(':les_id', $data['les_id']);
            $this->db->bind(':locatie_id', $data['locatie_id']);
            $this->db->bind(':datum_reservering', $data['datum_reservering']);
            $this->db->bind(':tijd_reservering', $data['tijd_reservering']);
            $this->db->bind(':totaal_bedrag', $data['prijs']);
        
            // Duo-velden (alleen invullen bij duo-les)
            // lessen met een id hoger dan een zijn allemaal duo lessen
            if ($data['les_id'] > 1) {
                if (empty($data['duo_naam']) || empty($data['duo_geboortedatum']) || empty($data['duo_telefoonnummer'])) {
                    $_SESSION['error'] = 'Alle duo-velden zijn verplicht voor deze les.';
                    return false;
                }
        
                $this->db->bind(':duo_naam', $data['duo_naam']);
                $this->db->bind(':duo_geboortedatum', $data['duo_geboortedatum']);
                $this->db->bind(':duo_telefoonnummer', $data['duo_telefoonnummer']);
            } else {
                $this->db->bind(':duo_naam', null);
                $this->db->bind(':duo_geboortedatum', null);
                $this->db->bind(':duo_telefoonnummer', null);
            }
        
            return $this->db->execute();
        }

        //als klant eerder geboekt heeft maar later duo-info wil toevoegen
        public function duo_info_reservering_toevoegen($data){
            $this->db->query('UPDATE reserveringen SET duo_naam = :duo_naam, duo_geboortedatum = :duo_geboortedatum, duo_telefoonnummer = :duo_telefoonnummer WHERE Id = :id');
            $this->db->bind(':duo_naam', $data['duo_naam']);
            $this->db->bind(':duo_geboortedatum', $data['duo_geboortedatum']);
            $this->db->bind(':duo_telefoonnummer', $data['duo_telefoonnummer']);
            $this->db->bind(':id', $_SESSION['reservering_maken']);

            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }

        public function gegevensWijzigen($data) {
            $this->db->query('UPDATE klant_acc SET emailadres = :emailadres, naam = :naam, geboortedatum = :geboortedatum, telefoonnummer = :telefoonnummer, woonplaats = :woonplaats, adres = :adres WHERE Id = :id');
            $this->db->bind(':emailadres', $data['emailadres']);
            $this->db->bind(':naam', $data['naam']);
            $this->db->bind(':geboortedatum', $data['geboortedatum']);
            $this->db->bind(':telefoonnummer', $data['telefoonnummer']);
            $this->db->bind(':woonplaats', $data['woonplaats']);
            $this->db->bind(':adres', $data['adres']);
            $this->db->bind(':id', $_SESSION['klant_id']);

            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }

        public function reserveringWijzigen($data) {
            // Controleer of $data een array is
            if (!is_array($data)) {
                $_SESSION['error'] = 'Ongeldige invoer: $data moet een array zijn.';
                return false;
            }

            $this->db->query('UPDATE reserveringen SET datum_reservering = :datum_reservering, tijd_reservering = :tijd_reservering WHERE Id = :id');
            $this->db->bind(':datum_reservering', $data['datum_reservering']);
            $this->db->bind(':tijd_reservering', $data['tijd_reservering']);
            $this->db->bind(':id', $data['reservering_id']);

            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }

        public function reserveringAnnuleren($reserveringId, $reden) {
            // Update the status of the reservation to "Geannuleerd" and set the cancellation reason
            $this->db->query('UPDATE reserveringen SET les_status = :status, reden_annulering = :reden WHERE Id = :id');
            $this->db->bind(':status', 'Geannuleerd');
            $this->db->bind(':reden', $reden);
            $this->db->bind(':id', $reserveringId);

            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function accountVerwijderen() {
            // Verwijder alle reserveringen van de klant
            $this->db->query("DELETE FROM reserveringen WHERE klant_id = :id");
            $this->db->bind(':id', $_SESSION['klant_id']);
            $this->db->execute();
        
            // Verwijder de klant zlf
            $this->db->query("DELETE FROM klant_acc WHERE id = :id");
            $this->db->bind(':id', $_SESSION['klant_id']);
            return $this->db->execute();
        }
        
        //haalt een specifieke reservering op via ID
        public function getReserveringById($reserveringId) {
            $this->db->query('SELECT * FROM reserveringen WHERE Id = :id');
            $this->db->bind(':id', $reserveringId);

            return $this->db->single();
        }

        //geeft toegang tot de database connectie 
        public function getDbConnection() {
            return $this->db->getConnection();
        }
    }
?>
