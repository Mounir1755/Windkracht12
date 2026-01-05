<?php
session_start(); // Start de sessie
require_once __DIR__ . '/../models/admin/admin.php';
//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../vendor/autoload.php';
        //These must be at the top of your script, not inside a function
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\SMTP;
        use PHPMailer\PHPMailer\Exception;


class admins {

    private $adminModel;

    public function __construct(){
        $this->adminModel = new admin();
    }


    public function login(){
        // kijkt naar of de email en wachtwoord zijn ingevuld
        if (!isset($_POST['emailadres']) || !isset($_POST['wachtwoord'])) {
            $_SESSION['error'] = 'Vul alle velden in aub.';
            header('Location: /login/index.php');
            exit();
        }

        // Sanitize POST data
        $data = [
            'emailadres' => htmlspecialchars(trim($_POST['emailadres'])),
            'wachtwoord' => trim($_POST['wachtwoord'])
        ];
        
        // kijkt naar of de email en wachtwoord zijn ingevuld maar voor de 2de keer
        // maar we kijken of nu de data binnen is gekomen
        if (empty($data['emailadres']) || empty($data['wachtwoord'])) {
            $_SESSION['error'] = 'Vul alle velden in aub.';
            header('Location: /login/index.php');
            exit();
        }

        // kijkt of de email gevonden is
        $gebruiker = $this->adminModel->zoekadminEmail($data['emailadres']);
        if ($gebruiker) {
            // checkt of het ingevulde wachtwoord het zelfde is als de wachtwoord in de database
            if (password_verify($data['wachtwoord'], $gebruiker->wachtwoord)) {
                // als deze het zelfde zijn wordt er een session gemaakt            
                $this->createadminSession($gebruiker);
                // als deze niet het zelfde zijn
            } else {
                // moet deze melding weergegeven worden
                $_SESSION['error'] = 'Onjuist wachtwoord.';
                header('Location: /login/admin/index.php');
                exit();
            }
        //als de email niet is gevonden
        } else {
            // moet deze melding weergegeven worden
            $_SESSION['error'] = 'Geen gebruiker gevonden met dit e-mailadres.';
            header('Location: /login/admin/index.php');
            exit();
        }
    }

    public function createadminSession($gebruiker) {
        // verbind admin_id met Id die is gevonden in de database
        $_SESSION['admin_id'] = $gebruiker->Id;
        // verbind emailadres met emailadres die is gevonden in de database
        $_SESSION['emailadres'] = $gebruiker->emailadres;
        // verbind naam met de naam die is gevonden in de database
        $_SESSION['naam'] = $gebruiker->naam;

        // Update de database om aan te geven dat de admin is ingelogd
        $stmt = $this->adminModel->getDbConnection()->prepare("UPDATE admin SET Ingelogd = 1, laatstingelogd = NOW() WHERE Id = :id");
        // laat weten dat de id in de database de id is die verbonden is met de session
        $stmt->bindParam(':id', $gebruiker->Id, PDO::PARAM_INT);
        // voert de statement uit
        $stmt->execute();

        // stuurt de gebuiker naar de dashboard
        header('Location: /dashboard/');
        // stop de statement na het uitvoeren zodat er geen redirect loops zullen plaats vinden
        // wat google niet zo leuk vindt
        exit();
    }

    public function uitloggen() {
        // kijkt of session is gestart
        if (isset($_SESSION['admin_id'])) {
            // Update de database om aan te geven dat de gebruiker is uitgelogd
            $stmt = $this->adminModel->getDbConnection()->prepare("UPDATE admin SET Ingelogd = 0, laatstuitgelogd = NOW() WHERE Id = :id");
            // laat weten dat de id in de database de id is die verbonden is met de session
            $stmt->bindParam(':id', $_SESSION['admin_id'], PDO::PARAM_INT);
            // voert de statement uit
            $stmt->execute();

            // disconnect de session id
            unset($_SESSION['admin_id']);
            // disconnect de session emailadres
            unset($_SESSION['emailadres']);
            // maakt de session kapot (stopt de session)
            session_destroy();
        }

        // stuurt de gebruiker naar de homepagina
        header('Location: /index.php');
        // stop de statement na het uitvoeren zodat er geen redirect loops zullen plaats vinden
        // wat google niet zo leuk vindt
        exit();
    }

    public function gegevensAanvullen() {
        // Sanitize POST data
        $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
        // linkt de inputs met wat in de database gezet moet worden
        $data = [
            'naam' => trim($_POST['naam']),
            'geboortedatum' => trim($_POST['geboortedatum']),
            'telefoonnummer' => trim($_POST['telefoonnummer']),
            'woonplaats' => trim($_POST['woonplaats']),
            'adres' => trim($_POST['adres']),
        ];

        // Controleert of alle velden zijn ingevuld
        if (empty($data['naam']) || empty($data['geboortedatum']) || empty($data['telefoonnummer']) || empty($data['woonplaats']) || empty($data['adres'])) {
            // laat melding zien
            $_SESSION['error'] = 'Vul alle velden in aub.';
            // houd de popup zichtbaar
            header('Location: /meer_info_nodig_popup.php');
            // stop de statement na het uitvoeren zodat er geen redirect loops zullen plaats vinden
            // wat google niet zo leuk vindt
            exit();
        }

        // kijkt of de statement is uitgevoerd in de model
        // zo ja laat succes melding zien
        // zo niet laat fout melding zien
        if ($this->adminModel->gegevens_aanvullen($data)) {
            $_SESSION['success'] = 'Gegevens succesvol aangevuld!';
            header('Location: /index.php');
        } else {
            $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
            header('Location: /meer_info_nodig_popup.php');
        }
        // stop de statement na het uitvoeren zodat er geen redirect loops zullen plaats vinden
        // wat google niet zo leuk vindt
        exit();
    }

    public function instructeursOphalen(){
        // Haal alle instructeurs op uit database
        $stmt = $this->adminModel->getDbConnection()->prepare("SELECT * FROM instructeur_acc");
        // voer de statement uit
        $stmt->execute();
        // returnt alle opgehaalde instructeurs als objecten
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getinstructeurById($id) {
        // haalt een specifieke instructeur op via zijn id
        $stmt = $this->adminModel->getDbConnection()->prepare("SELECT * FROM instructeur_acc WHERE id = :id");
        // ik weet wat dit doet alleen heb geen idee hoe ik het moet uitleggen
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        // voer de statement uit
        $stmt->execute();
        // returnt de opgehaalde instructeur als objecten
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function klantenOphalen(){
        // Haal alle klanten op uit database
        $stmt = $this->adminModel->getDbConnection()->prepare("SELECT * FROM klant_acc");
        // voer de statement uit
        $stmt->execute();
        // returnt alle opgehaalde klanten als objecten
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getKlantById($id) {
        // haalt een specifieke klant op via zijn id
        $stmt = $this->adminModel->getDbConnection()->prepare("SELECT * FROM klant_acc WHERE id = :id");
        // ik weet wat dit doet alleen heb geen idee hoe ik het moet uitleggen
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        // voer de statement uit
        $stmt->execute();
        // returnt de opgehaalde klant als objecten
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function rolToewijzen() {  
        // linkt de variable klantId met de klant_id die is opgehaald uit de form
        $klantId = $_POST['klant_id'];
        // voert taak uit in model voor de klantId
        $this->adminModel->rolToewijzen($klantId);
        // laat de succes melding zien
        $_SESSION['success'] = 'Rol succesvol toegewezen en klant verplaatst naar instructeur.';
        header('Location: /dashboard/overzichten/gebruikers/admin/instructeursoverzicht');
        // stop de statement na het uitvoeren zodat er geen redirect loops zullen plaats vinden
        // wat google niet zo leuk vindt
        exit();
    }
    
    public function reserveringenOphalen(){
        // Haal de reserveringen op van alle instructeur
        $stmt = $this->adminModel->getDbConnection()->prepare("SELECT 
                                                                r.Id AS reservering_id,
                                                                r.datum_reservering,
                                                                r.tijd_reservering,
                                                                r.les_status AS status,
                                                                r.duo_naam,
                                                                r.betaald,
                                                                
                                                                l.naam AS lesnaam,
                                                                l.duur AS Duur,
                                                                l.prijs AS Prijs,

                                                                loc.naam AS locatie,

                                                                i.voornaam AS instructeur_voornaam,
                                                                i.achternaam AS instructeur_achternaam,

                                                                k.voornaam AS klant_voornaam,
                                                                k.achternaam AS klant_achternaam

                                                            FROM reserveringen r
                                                            JOIN lessen l ON r.les_id = l.Id
                                                            JOIN locaties loc ON r.locatie_id = loc.Id
                                                            JOIN instructeur_acc i ON r.instructeur_id = i.Id
                                                            JOIN klant_acc k ON r.klant_id = k.Id");
        // voer de statement uit
        $stmt->execute();
        // returnt de opgehaalde reserveringen als objecten
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function reserveringenOphalen_instrctr() {
        if (!isset($_GET['Id']) || empty($_GET['Id'])) {
            die("Geen instructeur ID opgegeven.");
        }

        $instructeurId = $_GET['Id'];
        $reserveringen = $this->adminModel->reserveringenOphalen_instrctr($instructeurId);

        // Je zou dit eventueel door kunnen sturen naar de view
        // of gebruiken om verder te verwerken
        return $reserveringen;
    }

    public function getReserveringById($id) {
        // haalt een specifieke reservering op via zijn id
        $stmt = $this->adminModel->getDbConnection()->prepare("SELECT * FROM reserveringen WHERE id = :id");
        // ik weet wat dit doet alleen heb geen idee hoe ik het moet uitleggen
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        // voert de statement uit
        $stmt->execute();
        // returnt de opgehaalde reservering als object
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function lesStatusWijzigen() {  
        // haalt info op uit formulier
        $reserveringId = $_POST['reservering_id'];
        $status = $_POST['status'];
        $reden = trim($_POST['reden'] ?? '');
        
        // reden verplicht bij annulering
        if ($status === 'Geanulleerd' && empty($reden)) {
            die("Reden van annulering is verplicht.");
        }

        //hier wordt de mail van de klant uit de reservering gehaald met klant_id
        $klantEmail = $this->adminModel->getEmailByReserveringId($reserveringId);

        if ($klantEmail) {
                $mail = new PHPMailer(true);
                $mail->isSMTP();  
                $mail->SMTPAuth   = true;  
                $mail->Host       = 'smtp.gmail.com'; 
                $mail->Username   = 'windkracht12test@gmail.com';                     
                $mail->Password   = 'hate fdra zhfy lksp';         
                $mail->SMTPSecure = 'tls'; 
                $mail->Port       = 587;
    
                $mail->setFrom('windkracht12test@gmail.com', 'Terance Olieslager');
                $mail->addAddress($klantEmail);
                $mail->isHTML(true);
    
                // elke status heeft zijn eigen inhoud
                if ($status === 'Geanulleerd') {
                    $mail->Subject = 'Je les is geannuleerd';
                    $mail->Body = "Beste klant,<br><br>Helaas is je les geannuleerd.<br><strong>Reden: </strong>$reden<br><br>Met vriendelijke groet,<br>Windkracht12";
                } elseif ($status === 'Bevestigd') {
                    $mail->Subject = 'Bevestiging van je les';
                    $mail->Body = "Beste klant,<br><br>Je les is bevestigd, dit betekend dat les door gaat, We kijken ernaar uit je te zien!<br><br>Met vriendelijke groet,<br>Windkracht12";
                } elseif ($status === 'In Behandeling') {
                    $mail->Subject = 'Statusupdate van je les';
                    $mail->Body = "Beste klant,<br><br>De status van je les is gewijzigd naar: <strong>$status</strong>.<br><br>Met vriendelijke groet,<br>Windkracht12";
                }
                $mail->send();
            }

            // roept de functie aan uit het model om de status te wijzigen in de database
            $result = $this->adminModel->lesStatusWijzigen($reserveringId, $status, $reden);
        
        // laat melding zien aan de hand van of het uitvoeren van de statement/query of hoe je het ook wilt noemen is gelukt
        if ($result) {
            $_SESSION['success'] = 'status succesvol gewijzigd.';
            header('Location: /dashboard/overzichten/geplandelessen/admin/index.php');
        } else {
            $_SESSION['error'] = 'status niet kunnen wijzigen, probeer het later nog een keer.';
            header('Location: /dashboard/overzichten/geplandelessen/admin/index.php');
        }
        exit();
    }

    public function klantGegevensWijzigen() {
        // Sanitize POST data
        $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

        $klantId = trim($_POST['klant_id'] ?? '');
        $telefoonnummer = trim($_POST['tlfnnr'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $woonplaats = trim($_POST['woonplaats'] ?? '');
        $adres = trim($_POST['adres'] ?? '');



        // Roep model aan om klantgegevens te wijzigen
        if ($this->adminModel->klantGegevensWijzigen($klantId, $telefoonnummer, $email, $woonplaats, $adres)) {
            $_SESSION['success'] = 'Klantgegevens succesvol gewijzigd.';
            header('Location: /dashboard/overzichten/gebruikers/admin/klantenovericht/');
            exit();
        } else {
            $_SESSION['error'] = 'Er is iets misgegaan bij het wijzigen. Probeer het opnieuw.';
            header('Location: /dashboard/overzichten/gebruikers/admin/klantenoverzicht/klant_gegevens_Wijzigen.php?id=' . $klantId);
            exit();
        }
    }

    public function instructeurGegevensWijzigen() {
        // Sanitize POST data
        $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

        $instructeurId = trim($_POST['instructeur_id'] ?? '');
        $telefoonnummer = trim($_POST['tlfnnr'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $woonplaats = trim($_POST['woonplaats'] ?? '');
        $adres = trim($_POST['adres'] ?? '');



        // Roep model aan om instructeur gegevens te wijzigen
        if ($this->adminModel->instructeurGegevensWijzigen($instructeurId, $telefoonnummer, $email, $woonplaats, $adres)) {
            $_SESSION['success'] = 'instructeurgegevens succesvol gewijzigd.';
            header('Location: /dashboard/overzichten/gebruikers/admin/instructeursoverzicht/');
            exit();
        } else {
            $_SESSION['error'] = 'Er is iets misgegaan bij het wijzigen. Probeer het opnieuw.';
            header('Location: /dashboard/overzichten/gebruikers/admin/instructeursoverzicht/instructeur_gegevens_Wijzigen.php?Id=' . $instructeurId);
            exit();
        }
    }

    public function klantVerwijderen() {
        // linkt de variable klantId met de klant_id die is opgehaald uit de form
        // voert taak uit in model voor de klantId
        $klantId = trim($_POST['klant_id'] ?? '');
        // laat de succes melding zien
        if ($this->adminModel->klantVerwijderen($klantId)) {
            $_SESSION['success'] = 'klant succesvol verwijderd';
            header('Location: /dashboard/overzichten/gebruikers/admin/klantenovericht/');
            exit();
        } else {
            $_SESSION['error'] = 'Er is iets misgegaan bij het verwijderen. Probeer het opnieuw.';
            header('Location: /dashboard/overzichten/gebruikers/admin/klantenovericht/klant_verwijderen.php?Id=' . $klantId);
            exit();
        }
    }

    public function instructeurVerwijderen() {
        // linkt de variable instructeurId met de instructeur_id die is opgehaald uit de form
        // voert taak uit in model voor de instructeurId
        $instructeurId = trim($_POST['instructeur_id'] ?? '');
        // laat de succes melding zien
        if ($this->adminModel->instructeurVerwijderen($instructeurId)) {
            $_SESSION['success'] = 'instructeur succesvol verwijderd';
            header('Location: /dashboard/overzichten/gebruikers/admin/instructeursoverzicht/');
            exit();
        } else {
            $_SESSION['error'] = 'Er is iets misgegaan bij het verwijderen. Probeer het opnieuw.';
            header('Location: /dashboard/overzichten/gebruikers/admin/instructeurenovericht/instructeur_verwijderen.php?Id=' . $instructeurId);
            exit();
        }
    }
}

$init = new admins();

// controleert of een post requst is gedaan
//en roept de juiste funtie aan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['type'])) {
    switch ($_POST['type']) {
        case 'inloggen':
            $init->login();
            break;
        case 'gegevens_aanvullen':
            $init->gegevensAanvullen();
            break;
        case 'rolToewijzen':
            $init->rolToewijzen();
            break;
        case 'lesStatusWijzigen':
            $init->lesStatusWijzigen();
            break;
        case 'klantGegevensWijzigen':
            $init->klantGegevensWijzigen();
            break;
        case 'klantVerwijderen':
            $init->klantVerwijderen();
            break;
        case 'instructeurGegevensWijzigen':
            $init->instructeurGegevensWijzigen();
            break;
        case 'instructeurVerwijderen':
            $init->instructeurVerwijderen();
            break;
    }
} else {
    switch ($_GET['q'] ?? '') {
        case 'uitloggen':
            $init->uitloggen();
            break;
        default:
            header('Location: /index.php');
            exit();
    }
}
?>