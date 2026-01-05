<?php
    // ik heb alle commentaar zelf geschreven in de admin controller ik heb ai toen gevraagd om mijn schrijf stijl te analyseren
    // en te analyseren waar ik commentaar meestal plaats.

    // ik heb daarna gevraagd aan ai of het de commentaar voor mij kan toevoegen in mijn stijl
    // dat het ik gedaan om mij tijd te besparen anders zou ik alles zelf moeten typen
    // en dit zou mij heel veel tijd kosten.

    // hoop dat je het een beetje begrijpt :)


    // Configuratiebestand laden (waarschijnlijk DB instellingen)
    require_once __DIR__ . '/../../app/config/config.php';

    class admin {
        private $db;

        public function __construct() {
            // Initialisatie van de database-verbinding
            $this->db = new Database();
        }

        // Zoekt admin op basis van e-mailadres
        public function zoekadminEmail($emailadres) {
            $this->db->query('SELECT * FROM admin WHERE emailadres = :emailadres');
            $this->db->bind(':emailadres', $emailadres);

            $row = $this->db->single();

            if ($this->db->rowCount() > 0) {
                return $row;
            } else {
                return false;
            }
        }

        // Controleert e-mailadres + wachtwoord
        public function inloggen($emailadres, $wachtwoord) {
            $row = $this->zoekadminEmail($emailadres);
            if($row == false) return false;

            $hashedPassword = $row->wachtwoord;
            if (password_verify($wachtwoord, $hashedPassword)) {
                return true;
            } else {
                return false;
            }
        }

        // Admin-profielgegevens bijwerken
        public function gegevens_aanvullen($data) {
            $this->db->query('UPDATE admin SET naam = :naam, geboortedatum = :geboortedatum, telefoonnummer = :telefoonnummer, woonplaats = :woonplaats, adres = :adres WHERE Id = :id');
            
            // Binden van parameters
            $this->db->bind(':naam', $data['naam']);
            $this->db->bind(':geboortedatum', $data['geboortedatum']);
            $this->db->bind(':telefoonnummer', $data['telefoonnummer']);
            $this->db->bind(':woonplaats', $data['woonplaats']);
            $this->db->bind(':adres', $data['adres']);
            $this->db->bind(':id', $_SESSION['admin_id']);

            return $this->db->execute();
        }

        // Ophalen van alle instructeurs
        public function instructeursOphalen() {
            $this->db->query("SELECT * FROM instructeur_acc");
            return $this->db->resultSet();
        }

        // Haalt één instructeur op met ID
        public function getinstructeurById($id) {
            $this->db->query("SELECT * FROM instructeur_acc WHERE id = :id");
            $this->db->bind(':id', $id);
            return $this->db->single(); 
        }

        // Ophalen van alle klanten
        public function klantenOphalen() {
            $this->db->query("SELECT * FROM klant_acc");
            return $this->db->resultSet();
        }

        // Haalt één klant op met ID
        public function getKlantById($id) {
            $this->db->query("SELECT * FROM klant_acc WHERE id = :id");
            $this->db->bind(':id', $id);
            return $this->db->single(); 
        }

        // Verplaatst klant naar instructeur_acc en verwijdert oude klantgegevens
        public function rolToewijzen($klantId) {
            // Kopieer klantgegevens
            $this->db->query("INSERT INTO instructeur_acc 
                    (emailadres, wachtwoord, naam, geboortedatum, telefoonnummer, woonplaats, adres,
                    Ingelogd, laatstingelogd, laatstuitgelogd, DatumAangemaakt, DatumGewijzigd)
                SELECT 
                    emailadres, wachtwoord, naam, geboortedatum, telefoonnummer, woonplaats, adres,
                    Ingelogd, laatstingelogd, laatstuitgelogd, DatumAangemaakt, DatumGewijzigd
                FROM klant_acc WHERE id = :id"
            );
            $this->db->bind(':id', $klantId);
            $this->db->execute();
            
            // verwijderd alle reservering die de klant heeft gemaakt
            // meestal zijn het er geen
            // maar moet gedaan worden voor de zekerheid
            $this->db->query("DELETE FROM reserveringen WHERE klant_id = :id");
            $this->db->bind(':id', $klantId);
            $this->db->execute();

            // Klant verwijderen
            // zodat er geen dubbele accounts zijn
            $this->db->query("DELETE FROM klant_acc WHERE id = :id");
            $this->db->bind(':id', $klantId);
            $this->db->execute();
        }

        // Haalt reserveringen op incl. gekoppelde info
        public function reserveringenOphalen($adminId = null) {
            $this->db->query(
                "SELECT r.Id AS reservering_id,
                        r.datum_reservering,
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
                 ORDER BY r.datum_reservering ASC"
            );
            return $this->db->resultSet();
        }

        public function reserveringenOphalen_instrctr($instructeurId) {
            $this->db->query(
                "SELECT r.Id AS reservering_id,
                        r.datum_reservering,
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
                WHERE r.instructeur_id = :instructeurId
                ORDER BY r.datum_reservering ASC"
            );
            $this->db->bind(':instructeurId', $instructeurId);
            return $this->db->resultSet();
        }



        // Eén reservering opvragen
        public function getReserveringById($reserveringId) {
            $this->db->query("SELECT * FROM reserveringen WHERE id = :id");
            $this->db->bind(':id', $reserveringId);
            return $this->db->single(); 
        }

        // Haalt het e-mailadres op van een reservering
        public function getEmailByReserveringId($reserveringId) {
            $this->db->query("SELECT klant_acc.emailadres 
                              FROM reserveringen 
                              JOIN klant_acc ON reserveringen.klant_id = klant_acc.Id 
                              WHERE reserveringen.Id = :reservering_id");
            $this->db->bind(':reservering_id', $reserveringId);
            $row = $this->db->single();
            return $row ? $row->emailadres : null;
        }

        // Verandert lesstatus (en optioneel de reden)
        public function lesStatusWijzigen($reserveringId, $status, $reden = null) {
            if ($status === 'Geanulleerd') {
                $this->db->query('UPDATE reserveringen SET les_status = :status, reden_annulering = :reden WHERE id = :id');
                $this->db->bind(':status', $status);
                $this->db->bind(':reden', $reden);
            } else {
                $this->db->query('UPDATE reserveringen SET les_status = :status, reden_annulering = NULL WHERE id = :id');
                $this->db->bind(':status', $status);
            }

            $this->db->bind(':id', $reserveringId);
            return $this->db->execute();
        }

        public function klantGegevensWijzigen($klantId, $telefoonnummer, $email, $woonplaats, $adres) {
            $this->db->query('UPDATE klant_acc 
                SET telefoonnummer = :telefoonnummer, 
                    emailadres = :email, 
                    woonplaats = :woonplaats, 
                    adres = :adres 
                WHERE Id = :id');
            
            $this->db->bind(':telefoonnummer', $telefoonnummer);
            $this->db->bind(':email', $email);
            $this->db->bind(':woonplaats', $woonplaats);
            $this->db->bind(':adres', $adres);
            $this->db->bind(':id', $klantId);

            return $this->db->execute();
        }

        public function instructeurGegevensWijzigen($instructeurId, $telefoonnummer, $email, $woonplaats, $adres) {
            $this->db->query('UPDATE instructeur_acc 
                SET telefoonnummer = :telefoonnummer, 
                    emailadres = :email, 
                    woonplaats = :woonplaats, 
                    adres = :adres 
                WHERE Id = :id');
            
            $this->db->bind(':telefoonnummer', $telefoonnummer);
            $this->db->bind(':email', $email);
            $this->db->bind(':woonplaats', $woonplaats);
            $this->db->bind(':adres', $adres);
            $this->db->bind(':id', $instructeurId);

            return $this->db->execute();
        }

        public function klantVerwijderen($klantId) {
            $this->db->query("DELETE FROM reserveringen WHERE klant_id = :id");
            $this->db->bind(':id', $klantId);
            $this->db->execute();

            // Klant verwijderen
            // zodat er geen dubbele accounts zijn
            $this->db->query("DELETE FROM klant_acc WHERE id = :id");
            $this->db->bind(':id', $klantId);
            $this->db->execute();
            
            return $this->db->execute();
        }

        public function instructeurVerwijderen($instructeurId) {
            $this->db->query("DELETE FROM reserveringen WHERE instructeur_id = :id");
            $this->db->bind(':id', $instructeurId);
            $this->db->execute();

            // instructeur verwijderen
            // zodat er geen dubbele accounts zijn
            $this->db->query("DELETE FROM instructeur_acc WHERE id = :id");
            $this->db->bind(':id', $instructeurId);
            $this->db->execute();
            
            return $this->db->execute();
        }


        // Voor externe toegang tot de databaseconnectie (bv. voor transactiebeheer)
        public function getDbConnection() {
            return $this->db->getConnection();
        }
    }
?>
