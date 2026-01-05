<?php
// ROOT_PATH is een constante die aangeeft waar de root-map van je project zit
// __DIR__ is de map waar dit bestand staat, en met /../../ ga je 2 mappen omhoog
define('ROOT_PATH', __DIR__ . '/../../');

class Database {
    // Hier stel je de gegevens in die nodig zijn om verbinding te maken met de database

    private $host = 'localhost';       // De server waar je database draait (bij lokaal testen is dit vaak gewoon 'localhost')
    private $dbname = 'windkracht12db';// De naam van je database
    private $user = 'root';            // De gebruikersnaam om in te loggen op de database
    private $pass = 'Mounir030!?x123';                // Het wachtwoord van de databasegebruiker (hier leeg, dus geen wachtwoord)

    // Dit zijn variabelen voor PDO (de databaseverbinding en query)
    private $dbh;   // Database handler, dit is de daadwerkelijke connectie
    private $stmt;  // Statement handler, hierin komt je SQL-query te staan
    private $error; // Als er iets fout gaat bij verbinden, dan komt de foutmelding hierin

    // Deze functie wordt automatisch uitgevoerd als je een nieuw object maakt van deze class
    public function __construct()
    {
        // dsn = Data Source Name, hiermee vertel je PDO met welke database je wilt verbinden
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;

        // Opties voor de verbinding
        $options = array(
            PDO::ATTR_PERSISTENT => true,              // Houd de verbinding open (iets sneller)
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // Als er een fout is, gooi dan een exception (handig voor debuggen)
        );

        try {
            // Probeer de verbinding te maken met de database
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            // Als het niet lukt, vang de fout op en sla de melding op
            $this->error = $e->getMessage();
            echo $this->error; // Laat de foutmelding zien (handig bij het testen)
        }
    }

    // Haal de actieve verbinding op als je 'm ergens anders nodig hebt
    public function getConnection() {
        return $this->dbh;
    }

    // Bereid een SQL-query voor (zoals SELECT, INSERT, UPDATE)
    public function query($sql){
        $this->stmt = $this->dbh->prepare($sql); // Sla het voorbereid statement op
    }

    // Koppel een waarde aan een placeholder in je query, zoals :id of :naam
    public function bind($param, $value, $type = null){
        // Als er geen type is opgegeven, dan kijken we zelf wat voor type het is
        if(is_null($type)){
            switch (true) {
                case is_int($value):  // Als het een getal is
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value): // Als het true/false is
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value): // Als het niks is
                    $type = PDO::PARAM_NULL;
                    break;
                default:              // Anders behandelen we het als een tekst (string)
                    $type = PDO::PARAM_STR;
            }
        }

        // Bind de waarde aan de parameter in het statement
        $this->stmt->bindValue($param, $value, $type);
    }

    // Voer de SQL-query uit
    public function execute(){
        return $this->stmt->execute();
    }

    // Haal meerdere resultaten op als een lijst van objecten (vaak bij SELECT * FROM ...)
    public function resultSet(){
        $this->execute(); // Eerst uitvoeren
        return $this->stmt->fetchAll(PDO::FETCH_OBJ); // Geef alle rijen terug als objecten
    }

    // Haal één resultaat op (vaak bij SELECT ... WHERE id = ...)
    public function single(){
        $this->execute(); // Eerst uitvoeren
        return $this->stmt->fetch(PDO::FETCH_OBJ); // Geef één rij terug als object
    }

    // Tel hoeveel rijen er zijn aangepast of opgehaald
    public function rowCount(){
        return $this->stmt->rowCount();
    }
}
?>
