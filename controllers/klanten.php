<?php
// ik heb alle commentaar zelf geschreven in de admin controller ik heb ai toen gevraagd om mijn schrijf stijl te analyseren
// en te analyseren waar ik commentaar meestal plaats.

// ik heb daarna gevraagd aan ai of het de commentaar voor mij kan toevoegen in mijn stijl
// dat het ik gedaan om mij tijd te besparen anders zou ik alles zelf moeten typen
// en dit zou mij heel veel tijd kosten.

// hoop dat je het een beetje begrijpt :)



// Start de sessie om gegevens op te slaan tussen pagina's
session_start();

// Laad het klantmodel in
require_once __DIR__ . '/../models/klant/klant.php';

// Laad automatisch alle benodigde libraries via Composer (zoals PHPMailer)
require '../vendor/autoload.php';

// Importeer PHPMailer klassen om e-mails te kunnen versturen
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class klanten {

    // Houdt een instantie van het klantmodel bij
    private $klantModel;

    // Constructor maakt klantmodel aan
    public function __construct(){
        $this->klantModel = new klant();
    }

    // Verwerk registratieformulier
    public function registreren(){
        // Haal en trim gebruikersinvoer voor registratie
        $data = [
            'emailadres' => trim($_POST['emailadres']),
            'wachtwoord' => trim($_POST['wachtwoord']),
            'wachtwoord_herhalen' => trim($_POST['wachtwoord_herhalen'])
        ];

        // Valideer minimale lengte van het wachtwoord
        if (strlen($data['wachtwoord']) < 8) {
            $_SESSION['error'] = 'Het wachtwoord moet minimaal 8 tekens lang zijn.';
            header('Location: /registreren/index.php');
            exit();
        }

        // Controleer of de twee wachtwoorden overeenkomen
        if ($data['wachtwoord'] !== $data['wachtwoord_herhalen']) {
            $_SESSION['error'] = 'De wachtwoorden komen niet overeen.';
            header('Location: /registreren/index.php');
            exit();
        }

        // Controleer of e-mailadres al bestaat in de database
        if ($this->klantModel->zoekKlantEmail($data['emailadres'])) {
            $_SESSION['error'] = 'Dit e-mailadres is al geregistreerd.';
            header('Location: /registreren/index.php');
            exit();
        }

        // Versleutel het wachtwoord met bcrypt voor veilige opslag
        $data['wachtwoord'] = password_hash($data['wachtwoord'], PASSWORD_DEFAULT);

        // Sla nieuwe klant op in de database
        if ($this->klantModel->registreren($data)) {
            $_SESSION['success'] = 'Uw account is succesvol aangemaakt! U kunt nu inloggen.';
            header('Location: /registreren/index.php');
        } else {
            $_SESSION['error'] = 'Er is iets misgegaan tijdens het registreren. Probeer het opnieuw.';
            header('Location: /registreren/index.php');
        }
        exit();
    }

    // Verwerk loginformulier
    public function login(){
        // Controleer of verplichte velden zijn ingevuld bij login
        if (!isset($_POST['emailadres']) || !isset($_POST['wachtwoord'])) {
            $_SESSION['error'] = 'Vul alle velden in aub.';
            header('Location: /login/klant/');
            exit();
        }

        // Sanitize POST data
        $data = [
            'emailadres' => htmlspecialchars(trim($_POST['emailadres'])),
            'wachtwoord' => trim($_POST['wachtwoord'])
        ];

        // Controleer nogmaals op lege waarden
        if (empty($data['emailadres']) || empty($data['wachtwoord'])) {
            $_SESSION['error'] = 'Vul alle velden in aub.';
            header('Location: /login/klant/');
            exit();
        }

        // Zoek de gebruiker op basis van e-mailadres
        $gebruiker = $this->klantModel->zoekKlantEmail($data['emailadres']);
        if ($gebruiker) {
            // Verifieer wachtwoord tegen gehashte versie in database
            if (password_verify($data['wachtwoord'], $gebruiker->wachtwoord)) {
                // Start sessie na succesvolle login en update login status
                $this->createKlantSession($gebruiker);
            } else {
                $_SESSION['error'] = 'Onjuist wachtwoord.';
                header('Location: /login/klant/');
                exit();
            }
        } else {
            $_SESSION['error'] = 'Geen gebruiker gevonden met dit e-mailadres.';
            header('Location: /login/klant/');
            exit();
        }
    }

    // Zet sessiegegevens en update database met login tijd
    public function createKlantSession($gebruiker) {
        $_SESSION['klant_id'] = $gebruiker->Id;
        $_SESSION['emailadres'] = $gebruiker->emailadres;
        $_SESSION['naam'] = $gebruiker->naam;

        $stmt = $this->klantModel->getDbConnection()->prepare("UPDATE klant_acc SET Ingelogd = 1, laatstingelogd = NOW() WHERE Id = :id");
        $stmt->bindParam(':id', $gebruiker->Id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: /index.php');
        exit();
    }

    // Update database bij uitloggen en vernietig sessie
    public function uitloggen() {
        if (isset($_SESSION['klant_id'])) {
            $stmt = $this->klantModel->getDbConnection()->prepare("UPDATE klant_acc SET Ingelogd = 0, laatstuitgelogd = NOW() WHERE Id = :id");
            $stmt->bindParam(':id', $_SESSION['klant_id'], PDO::PARAM_INT);
            $stmt->execute();

            unset($_SESSION['klant_id']);
            unset($_SESSION['emailadres']);
            session_destroy();
        }

        // Vernietig de sessie
        session_start();
        session_unset();
        session_destroy();

        // Stuur de gebruiker naar de homepagina
        header('Location: /index.php');
        exit();
    }

    // Haal aanvullende klantgegevens op en valideer invoer
    public function gegevensAanvullen() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'naam' => trim($_POST['naam']),
                'geboortedatum' => trim($_POST['geboortedatum']),
                'telefoonnummer' => trim($_POST['telefoonnummer']),
                'woonplaats' => trim($_POST['woonplaats']),
                'adres' => trim($_POST['adres']),
            ];

            // Valideer verplichte velden
            if (empty($data['naam']) || empty($data['geboortedatum']) || empty($data['telefoonnummer']) || empty($data['woonplaats']) || empty($data['adres'])) {
                $_SESSION['error'] = 'Vul alle velden in aub.';
                header('Location: /profiel/aanvullen.php');
                exit();
            }

            // Update klantgegevens in de database
            if ($this->klantModel->gegevens_aanvullen($data)) {
                $_SESSION['success'] = 'Gegevens succesvol aangevuld!';
                header('Location: /index.php');
            } else {
                $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
                header('Location: /profiel/aanvullen.php');
            }
            exit();
        }
    }

    // Haal reserveringen van de ingelogde klant op uit de database
    public function reserveringenOphalen(){
        $stmt = $this->klantModel->getDbConnection()->prepare("SELECT * FROM reserveringen WHERE klant_id = :klant_id");
        $stmt->bindParam(':klant_id', $_SESSION['klant_id'], PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Verwerk reservering, controleer invoer en verzend bevestiging
    public function reservering_maken() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'les_id' => isset($_POST['les_id']) ? trim($_POST['les_id']) : '',
                'klant_id' => $_SESSION['klant_id'] ?? '',
                'locatie_id' => isset($_POST['locatie_id']) ? trim($_POST['locatie_id']) : '',
                'datum_reservering' => isset($_POST['datum']) ? trim($_POST['datum']) : '',
                'tijd_reservering' => isset($_POST['tijd']) ? trim($_POST['tijd']) : '',
                'totaal_bedrag' => isset($_POST['prijs']) ? trim($_POST['prijs']) : 0,
                'betaald' => 0,
                'instructeur_id' => 1
            ];

            // Valideer invoer
            if (empty($data['les_id']) || empty($data['klant_id']) || empty($data['locatie_id']) || empty($data['datum_reservering']) || empty($data['tijd_reservering'])) {
                $_SESSION['error'] = 'Alle velden zijn verplicht.';
                header('Location: /lessen/');
                exit();
            }

            // Voeg reservering toe aan database met of zonder duo-info
            $stmt = $this->klantModel->getDbConnection()->prepare("
                INSERT INTO reserveringen 
                    (les_id, klant_id, duo_naam, duo_geboortedatum, duo_telefoonnummer, locatie_id, datum_reservering, tijd_reservering, totaal_bedrag, betaald, instructeur_id, DatumAangemaakt, DatumGewijzigd)
                VALUES 
                    (:les_id, :klant_id, :duo_naam, :duo_geboortedatum, :duo_telefoonnummer, :locatie_id, :datum_reservering, :tijd_reservering, :totaal_bedrag, :betaald, :instructeur_id, sysdate(6), sysdate(6))");

            if ($data['les_id'] > 1) {
                $stmt->bindParam(':duo_naam', $_POST['duo_naam'], PDO::PARAM_STR);
                $stmt->bindParam(':duo_geboortedatum', $_POST['duo_geboortedatum'], PDO::PARAM_STR);
                $stmt->bindParam(':duo_telefoonnummer', $_POST['duo_telefoonnummer'], PDO::PARAM_STR);
            } else {
                $stmt->bindValue(':duo_naam', null, PDO::PARAM_NULL);
                $stmt->bindValue(':duo_geboortedatum', null, PDO::PARAM_NULL);
                $stmt->bindValue(':duo_telefoonnummer', null, PDO::PARAM_NULL);
            }

            $stmt->bindParam(':les_id', $data['les_id'], PDO::PARAM_INT);
            $stmt->bindParam(':klant_id', $data['klant_id'], PDO::PARAM_INT);
            $stmt->bindParam(':locatie_id', $data['locatie_id'], PDO::PARAM_INT);
            $stmt->bindParam(':datum_reservering', $data['datum_reservering'], PDO::PARAM_STR);
            $stmt->bindParam(':tijd_reservering', $data['tijd_reservering'], PDO::PARAM_STR);
            $stmt->bindParam(':totaal_bedrag', $data['totaal_bedrag'], PDO::PARAM_STR);
            $stmt->bindParam(':betaald', $data['betaald'], PDO::PARAM_INT);
            $stmt->bindParam(':instructeur_id', $data['instructeur_id'], PDO::PARAM_INT);

            $mail = new PHPMailer(true);
            $mail->isSMTP();  
            $mail->SMTPAuth = true;  
            $mail->Host = 'smtp.gmail.com'; 
            $mail->Username = 'windkracht12test@gmail.com';                     
            $mail->Password = 'hate fdra zhfy lksp';
            $mail->SMTPSecure = "tls"; 
            $mail->Port = 587;

            $mail->setFrom('windkracht12test@gmail.com', 'Terance Olieslager');
            $mail->addAddress($_SESSION['emailadres'], $_SESSION['naam']);
            $mail->isHTML(true);
            $mail->Subject = 'bevesteging reservering';
            $mail->Body = 'Je hebt een les reservering gemaakt voor<br>' . $data['datum_reservering'] . ' om ' . $data['tijd_reservering'] . '<br> in ' . $data['locatie_id'] . '<br>, deze zal bevestigd worden na de betaling van ' . $data['totaal_bedrag'] . ' naar de <bold>iban: NL00INGB0000000000 </bold>onder vermelding van je naam en de datum van de les.';

            $mail->send();

            if ($stmt->execute()) {
                $_SESSION['success'] = 'Reservering succesvol aangemaakt! Check je e-mail!';
                header('Location: /lessen/index.php');
            } else {
                $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
                header('Location: /lessen/index.php');
            }
            exit();
        }
    }

    // Verwerk extra duo-informatie voor reservering
    public function duo_info_reservering_toevoegen() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            
            $data = [
                'duo_naam' => trim($_POST['duo_naam']),
                'duo_geboortedatum' => trim($_POST['duo_geboortedatum']),
                'duo_telefoonnummer' => trim($_POST['duo_telefoonnummer'])
            ];

            // Controleer of alle duo-velden correct zijn ingevuld
            if (
                $data['duo_naam'] == 'geen duo' ||
                $data['duo_geboortedatum'] == 'geen duo' ||
                $data['duo_telefoonnummer'] == 'geen duo'
            ) {
                $_SESSION['error'] = 'Vul alle velden in aub.';
                header('Location: /lessen/');
                exit();
            }

            if ($this->klantModel->duo_info_reservering_toevoegen($data)) {
                $_SESSION['success'] = 'Duo-gegevens succesvol toegevoegd!';
                header('Location: /lessen/');
            } else {
                $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
                header('Location: /lessen/');
            }
            exit();
        }
    }

    public function gegevensWijzigen() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'id' => $_POST['id'],
                'emailadres' => trim($_POST['emailadres']),
                'naam' => trim($_POST['naam']),
                'geboortedatum' => trim($_POST['geboortedatum']),
                'telefoonnummer' => trim($_POST['telefoonnummer']),
                'woonplaats' => trim($_POST['woonplaats']),
                'adres' => trim($_POST['adres'])
            ];

            // Valideer invoer
            if (empty($data['emailadres']) || empty($data['naam']) || empty($data['geboortedatum']) || empty($data['telefoonnummer']) || empty($data['woonplaats']) || empty($data['adres'])) {
                $_SESSION['error'] = 'Vul alle velden in aub.';
                header('Location: /dashboard/accountbeheer/gegevenswijzigen/klant/');
                exit();
            }

            // Update klantgegevens in de database
            if ($this->klantModel->gegevensWijzigen($data)) {
                $_SESSION['success'] = 'Gegevens succesvol gewijzigd!';
                header('Location: /dashboard/accountbeheer/');
            } else {
                $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
                header('Location: /dashboard/accountbeheer/gegevenswijzigen/klant/');
            }
            exit();
        }
    }

    public function getReserveringById($id) {
        // haalt een specifieke reservering op via zijn id
        $stmt = $this->klantModel->getDbConnection()->prepare("SELECT * FROM reserveringen WHERE id = :id");
        // ik weet wat dit doet alleen heb geen idee hoe ik het moet uitleggen
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        // voert de statement uit
        $stmt->execute();
        // returnt de opgehaalde reservering als object
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function reserveringWijzigen() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'reservering_id' => $_POST['reservering_id'] ?? null,
                'datum_reservering' => isset($_POST['datum_reservering']) ? trim($_POST['datum_reservering']) : '',
                'tijd_reservering' => isset($_POST['tijd_reservering']) ? trim($_POST['tijd_reservering']) : ''
            ];

            // Validate required fields
            if (empty($data['reservering_id']) || empty($data['datum_reservering']) || empty($data['tijd_reservering'])) {
                $_SESSION['error'] = 'Alle velden zijn verplicht.';
                header('Location: /dashboard/reserveringbeheer/reserveringwijzigen/');
                exit();
            }

            // Update reservation in the database
            if ($this->klantModel->reserveringWijzigen($data)) {
                $_SESSION['success'] = 'Reservering succesvol gewijzigd!';
                header('Location: /dashboard/overzichten/geplandelessen/klant/');
            } else {
                $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
                header('Location: /dashboard/reserveringbeheer/reserveringwijzigen/');
            }
            exit();
        }
    }

    public function reserveringAnnuleren() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $reservering_id = $_POST['reservering_id'] ?? null;
            $reden = $_POST['reden'] ?? '';

            if ($reservering_id) {
                $this->klantModel->reserveringAnnuleren($reservering_id, $reden);
                $_SESSION['success'] = 'Reservering succesvol geannuleerd!';
                header('Location: /dashboard/overzichten/geplandelessen/klant/');
            };
            exit();
        }
    }	

    //ai heeft dit stukje geschreven
    //ik had geen idee hoe dit gemaakt moest worden
    public function accountVerwijderen() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
    
            $id = $_POST['id'] ?? null;
    
            if ($id) {
                $this->klantModel->accountVerwijderen($id);
    
                // Sessie stoppen
                session_unset();
                session_destroy();
    
                // Redirect naar homepage
                header("Location: /index.php");
                exit();
            } else {
                // Geen ID meegegeven
                echo "Geen ID opgegeven.";
            }
        }
    }
}

// Initialiseer klantencontroller
$init = new klanten();

// Verwerk acties op basis van POST-type (bijv. registreren, inloggen)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['type'])) {
    switch ($_POST['type']) {
        case 'registreren':
            $init->registreren();
            break;
        case 'inloggen':
            $init->login();
            break;
        case 'gegevens_aanvullen':
            $init->gegevensAanvullen();
            break;
        case 'reservering_maken':
            $init->reservering_maken();
            break;
        case 'duo_info_reservering_toevoegen':
            $init->duo_info_reservering_toevoegen();
            break;
        case 'gegevensWijzigen':
            $init->gegevensWijzigen();
            break;
        case 'reserveringWijzigen':
            $init->reserveringWijzigen();
            break;
        case 'reserveringAnnuleren':
            $init->reserveringAnnuleren();
            break;
        case 'accountVerwijderen':
            $init->accountVerwijderen();
            break;
    }
} else {
    // Verwerk GET-verzoeken zoals uitloggen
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
