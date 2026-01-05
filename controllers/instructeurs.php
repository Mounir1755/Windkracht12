<?php
// ik heb alle commentaar zelf geschreven in de admin controller ik heb ai toen gevraagd om mijn schrijf stijl te analyseren
// en te analyseren waar ik commentaar meestal plaats.

// ik heb daarna gevraagd aan ai of het de commentaar voor mij kan toevoegen in mijn stijl
// dat het ik gedaan om mij tijd te besparen anders zou ik alles zelf moeten typen
// en dit zou mij heel veel tijd kosten.

// hoop dat je het een beetje begrijpt :)

session_start(); // Start de sessie zodat we kunnen werken met $_SESSION (voor foutmeldingen, gebruikersinfo, etc.)

// Haalt het instructeur model op dat verantwoordelijk is voor de database interactie
require_once __DIR__ . '/../models/instructeur/instructeur.php';

// Laadt PHPMailer (via Composer) zodat we e-mails kunnen versturen (bijv. later voor wachtwoord vergeten)
require '../vendor/autoload.php';

// Nodig om PHPMailer goed te gebruiken
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


// Class voor alles wat met instructeurs te maken heeft, zoals inloggen, uitloggen, gegevens aanvullen enz.
class instructeurs {

    private $instructeurModel; // hier slaan we het model op zodat we ermee kunnen werken

    public function __construct(){
        // Zorgt ervoor dat we toegang krijgen tot de functies van het instructeur model
        $this->instructeurModel = new instructeur();
    }

    // Inlogfunctie voor instructeurs
    public function login(){

        // Checkt of email en wachtwoord zijn meegegeven via het formulier
        if (!isset($_POST['emailadres']) || !isset($_POST['wachtwoord'])) {
            $_SESSION['error'] = 'Vul alle velden in aub.'; // foutmelding als iets ontbreekt
            header('Location: /login/instructeur/index.php');
            exit();
        }

        // Maakt input schoon en zet het in een array
        $data = [
            'emailadres' => htmlspecialchars(trim($_POST['emailadres'])), // voorkomt XSS
            'wachtwoord' => trim($_POST['wachtwoord']) // haalt spaties weg
        ];

        // Controle op lege velden (voor de zekerheid)
        if (empty($data['emailadres']) || empty($data['wachtwoord'])) {
            $_SESSION['error'] = 'Vul alle velden in aub.';
            header('Location: /login/instructeur/index.php');
            exit();
        }

        // Zoekt gebruiker in database op basis van email
        $gebruiker = $this->instructeurModel->zoekinstructeurEmail($data['emailadres']);

        if ($gebruiker) {
            // Vergelijkt ingevuld wachtwoord met de gehashte versie uit de database
            if (password_verify($data['wachtwoord'], $gebruiker->wachtwoord)) {
                // Alles klopt: start sessie voor deze gebruiker
                $this->createinstructeurSession($gebruiker);
            } else {
                // Wachtwoord klopt niet
                $_SESSION['error'] = 'Onjuist wachtwoord.';
                header('Location: /login/instructeur/index.php');
                exit();
            }
        } else {
            // Gebruiker bestaat niet
            $_SESSION['error'] = 'Geen gebruiker gevonden met dit e-mailadres.';
            header('Location: /login/instructeur/index.php');
            exit();
        }
    }

    // Slaat gebruikersgegevens op in sessie en update loginstatus in de database
    public function createinstructeurSession($gebruiker) {
        // Zet gegevens in sessie zodat we weten wie is ingelogd
        $_SESSION['instructeur_id'] = $gebruiker->Id;
        $_SESSION['emailadres'] = $gebruiker->emailadres;
        $_SESSION['naam'] = $gebruiker->naam;

        // Zet in de database dat deze instructeur is ingelogd + tijdstempel
        $stmt = $this->instructeurModel->getDbConnection()->prepare("UPDATE instructeur_acc SET Ingelogd = 1, laatstingelogd = NOW() WHERE Id = :id");
        $stmt->bindParam(':id', $gebruiker->Id, PDO::PARAM_INT);
        $stmt->execute();

        // Na succesvolle login: stuur naar dashboard
        header('Location: /dashboard/index.php');
        exit();
    }

    // Logt de instructeur uit
    public function uitloggen() {
        if (isset($_SESSION['instructeur_id'])) {
            // Update database: instructeur is uitgelogd
            $stmt = $this->instructeurModel->getDbConnection()->prepare("UPDATE instructeur_acc SET Ingelogd = 0, laatstuitgelogd = NOW() WHERE Id = :id");
            $stmt->bindParam(':id', $_SESSION['instructeur_id'], PDO::PARAM_INT);
            $stmt->execute();

            // Haal alles uit de sessie
            unset($_SESSION['instructeur_id']);
            unset($_SESSION['emailadres']);
            session_destroy(); // vernietigt de sessie compleet
        }

        // Na uitloggen: terug naar home
        header('Location: /index.php');
        exit();
    }

    // Verwerkt formulier voor aanvullende profielgegevens (zoals adres, geboortedatum etc.)
    public function gegevensAanvullen() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Maakt alle input veilig tegen speciale tekens
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            // Zet de gegevens in een array
            $data = [
                'naam' => trim($_POST['naam']),
                'geboortedatum' => trim($_POST['geboortedatum']),
                'telefoonnummer' => trim($_POST['telefoonnummer']),
                'woonplaats' => trim($_POST['woonplaats']),
                'adres' => trim($_POST['adres']),
            ];

            // Checkt of velden zijn ingevuld
            if (empty($data['naam']) || empty($data['geboortedatum']) || empty($data['telefoonnummer']) || empty($data['woonplaats']) || empty($data['adres'])) {
                $_SESSION['error'] = 'Vul alle velden in aub.';
                header('Location: /profiel/aanvullen.php');
                exit();
            }

            // Probeer de gegevens op te slaan
            if ($this->instructeurModel->gegevens_aanvullen($data)) {
                $_SESSION['success'] = 'Gegevens succesvol aangevuld!';
                header('Location: /index.php');
            } else {
                $_SESSION['error'] = 'Er is iets misgegaan. Probeer het opnieuw.';
                header('Location: /profiel/aanvullen.php');
            }
            exit();
        }
    }

    // Haalt alle reserveringen op die bij de ingelogde instructeur horen
    public function reserveringenOphalen(){
        // Bereidt een SQL-query voor
        $stmt = $this->instructeurModel->getDbConnection()->prepare("SELECT * FROM reserveringen WHERE instructeur_id = :instructeur_id");
        $stmt->bindParam(':instructeur_id', $_SESSION['instructeur_id'], PDO::PARAM_INT);
        $stmt->execute();
        $reserveringen = $stmt->fetchAll(PDO::FETCH_OBJ); // zorgt ervoor dat de functie dingetje een naam heeft en met die naam opgeroepen kan worden hieronder
        
        // Return alle reserveringen zodat je ze in de view kunt gebruiken
        return $reserveringen;
    }

    public function klantenOphalen(){
        // Haal alle klanten op uit database
        $stmt = $this->instructeurModel->getDbConnection()->prepare("SELECT * FROM klant_acc");
        // voer de statement uit
        $stmt->execute();
        // returnt alle opgehaalde klanten als objecten
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
        
}

// Maakt instantie van de instructeurs-class
$init = new instructeurs();

// Als er iets is verstuurd via POST (bijv. formulier), kies juiste functie
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['type'])) {
    switch ($_POST['type']) {
        case 'inloggen':
            $init->login(); // Roep login functie aan
            break;
        case 'gegevens_aanvullen':
            $init->gegevensAanvullen(); // Roep functie voor aanvullen aan
            break;
    }
} else {
    // Als het een GET is (bijv. uitloggen via link), kijk naar 'q'
    switch ($_GET['q'] ?? '') {
        case 'uitloggen':
            $init->uitloggen();
            break;
        default:
            // Als er niks specifieks is, ga terug naar homepagina
            header('Location: /index.php');
            exit();
    }
}
?>
