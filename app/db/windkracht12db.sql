-- step 01
-- **************************************************************
-- Doel : maak een nieuwe database voor het opslaan van informatie
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      Database Maken
-- **************************************************************
-- Verwijder Database 
DROP DATABASE IF EXISTS `windkracht12db`;

-- Maak een nieuwe database aan windkracht12db 
CREATE DATABASE `windkracht12db`;

-- Gebruik maken van database
USE `windkracht12db`;



-- step 01
-- **************************************************************
-- Doel : Maak een nieuwe tabel voor het opslaan van locaties
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      Tabel locaties
-- **************************************************************
CREATE TABLE locaties
(
    Id          INT           NOT NULL    PRIMARY KEY     AUTO_INCREMENT,
    Naam        VARCHAR(50)   NOT NULL,
    IsActief    BIT           NOT NULL    DEFAULT 1
) ENGINE=InnoDB;



-- step 02
-- **************************************************************
-- Doel : Maak een nieuwe tabel voor het opslaan van lessen
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      Tabel lessen
-- **************************************************************
CREATE TABLE lessen
(
    Id                     INT                                NOT NULL    PRIMARY KEY   AUTO_INCREMENT,
    Naam                   VARCHAR(20)                        NOT NULL,
    Duur                   TIME(6)                            NOT NULL,
    Dagen                  DECIMAL(1,0)                       NOT NULL,
    Prijs                  DECIMAL(5,0)                       NOT NULL,
    MaxAantalPersonen      DECIMAL(2,0)                       NOT NULL,
    LocatieId              INT                                NOT NULL,
    IsActief               BIT                                NOT NULL    DEFAULT 1,
    Opmerking              VARCHAR(250)                           NULL    DEFAULT NULL,    
    DatumAangemaakt        DATETIME(6)                        NOT NULL,
    DatumGewijzigd         DATETIME(6)                        NOT NULL,

    FOREIGN KEY (LocatieId) REFERENCES locaties(Id)
) ENGINE=InnoDB;



-- step 03
-- **************************************************************
-- Doel : Voeg gegevens toe aan de tabel 'locaties'
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      gegevens locaties
-- **************************************************************
INSERT INTO locaties 
(
    Naam
) 
VALUES
    ('Zandvoort'),
    ('Muiderberg'),
    ('Wijk aan Zee'),
    ('IJmuiden'),
    ('Scheveningen'),
    ('Hoek van Holland');



-- step 04
-- **************************************************************
-- Doel : Voeg gegevens toe aan de tabel 'lessen'
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      gegevens lessen
-- **************************************************************
INSERT INTO lessen
(
    Naam,
    Duur,
    Dagen,
    Prijs,
    MaxAantalPersonen,
    LocatieId,
    IsActief,
    Opmerking,
    DatumAangemaakt,
    DatumGewijzigd
)
VALUES
    ('Privéles', '02:30:00', 1, 175, 1, 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    ('Losse Duo les', '03:30:00', 1, 135, 2, 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    ('Losse Duo 3 lessen', '10:30:00', 3, 375, 2, 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    ('Losse Duo 5 lessen', '17:30:00', 5, 675, 2, 1, 1, NULL, SYSDATE(6), SYSDATE(6));



-- step 01
-- **************************************************************
-- Doel : Maak een nieuwe tabel voor het opslaan van klanten accounts
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      Tabel klanten
-- **************************************************************
CREATE TABLE klant_acc
(
    Id                     INT                                NOT NULL    PRIMARY KEY   AUTO_INCREMENT,
    emailadres             VARCHAR(50)                        NOT NULL,
    wachtwoord             VARCHAR(255)                       NOT NULL,
    naam                   VARCHAR(100)                           NULL,
    geboortedatum          DATE                                   NULL,
    telefoonnummer         VARCHAR(20)                            NULL,
    woonplaats             VARCHAR(100)                           NULL,
    adres                  VARCHAR(255)                           NULL,
    Ingelogd               BIT                                NOT NULL    DEFAULT 0,
    laatstingelogd         DATETIME(6)                        NOT NULL,
    laatstuitgelogd        DATETIME(6)                        NOT NULL,
    DatumAangemaakt        DATETIME(6)                        NOT NULL,
    DatumGewijzigd         DATETIME(6)                        NOT NULL
) ENGINE=InnoDB;



-- step 02
-- **************************************************************
-- Doel : Voeg gegevens toe aan de tabel 'klant_acc'
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      gegevens lessen
-- **************************************************************
INSERT INTO klant_acc (
    emailadres,
    wachtwoord,
    naam,
    geboortedatum,
    telefoonnummer,
    woonplaats,
    adres,
    Ingelogd,
    laatstingelogd,
    laatstuitgelogd,
    DatumAangemaakt,
    DatumGewijzigd
) VALUES (
    'klant1@example.com', '$hashedPassword', 'Klant 1', '1990-01-01', '0612345678', 'Amsterdam', 'Damstraat 1', 0, SYSDATE(6), SYSDATE(6), SYSDATE(6), SYSDATE(6));



-- step 01
-- ***************************************************************************
-- Doel : Maak een nieuwe tabel voor het opslaan van instructeur_acc accounts
-- ***************************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  ******        ******               ************
-- 01      28-04-2025   Mounir Balikane      Tabel instructeur_acc
-- ***************************************************************************
CREATE TABLE instructeur_acc
(
    Id                     INT                                NOT NULL    PRIMARY KEY   AUTO_INCREMENT,
    emailadres             VARCHAR(50)                        NOT NULL,
    wachtwoord             VARCHAR(255)                       NOT NULL,
    naam                   VARCHAR(100)                           NULL,
    geboortedatum          DATE                                   NULL,
    telefoonnummer         VARCHAR(20)                            NULL,
    woonplaats             VARCHAR(100)                           NULL,
    adres                  VARCHAR(255)                           NULL,
    bsn_nummer             VARCHAR(9)                             NULL,
    Ingelogd               BIT                                NOT NULL    DEFAULT 0,
    laatstingelogd         DATETIME(6)                        NOT NULL,
    laatstuitgelogd        DATETIME(6)                        NOT NULL,
    DatumAangemaakt        DATETIME(6)                        NOT NULL,
    DatumGewijzigd         DATETIME(6)                        NOT NULL
) ENGINE=InnoDB;



-- step 02
-- **************************************************************
-- Doel : Voeg gegevens toe aan de tabel 'instructeur_acc'
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      27-04-2025   Mounir Balikane      gegevens lessen
-- **************************************************************
insert into instructeur_acc
(
    emailadres,
    wachtwoord,
    naam,
    geboortedatum,
    telefoonnummer,
    woonplaats,
    adres,
    bsn_nummer,
    Ingelogd,
    laatstingelogd,
    laatstuitgelogd,
    DatumAangemaakt,
    DatumGewijzigd
)
values
    ('instructeur@example.com', 'password123', 'Jan Jansen', '1990-01-01', '0612345678', 'Amsterdam', 'Damstraat 1', '123456789', 0, SYSDATE(6), SYSDATE(6), SYSDATE(6), SYSDATE(6));



-- step 01
-- ***************************************************************************
-- Doel : Maak een nieuwe tabel voor het opslaan van ADMIN account
-- ***************************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  ******        ******               ************
-- 01      28-04-2025   Mounir Balikane      Tabel ADMIN
-- ***************************************************************************
CREATE TABLE ADMIN
(
    Id                     INT                                NOT NULL    PRIMARY KEY   AUTO_INCREMENT,
    emailadres             VARCHAR(50)                        NOT NULL,
    wachtwoord             VARCHAR(255)                       NOT NULL,
    naam                   VARCHAR(100)                           NULL,
    geboortedatum          DATE                                   NULL,
    telefoonnummer         VARCHAR(20)                            NULL,
    woonplaats             VARCHAR(100)                           NULL,
    adres                  VARCHAR(255)                           NULL,
    bsn_nummer             VARCHAR(9)                             NULL,
    Ingelogd               BIT                                NOT NULL    DEFAULT 0,
    laatstingelogd         DATETIME(6)                        NOT NULL,
    laatstuitgelogd        DATETIME(6)                        NOT NULL,
    DatumAangemaakt        DATETIME(6)                        NOT NULL,
    DatumGewijzigd         DATETIME(6)                        NOT NULL
) ENGINE=InnoDB;


-- step 01
-- **************************************************************
-- Doel : Maak een nieuwe tabel voor het opslaan van lessen reserveringen
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      28-04-2025   Mounir Balikane      Tabel reserveringen
-- **************************************************************


CREATE TABLE reserveringen
(
    Id                  INT             NOT NULL    PRIMARY KEY   AUTO_INCREMENT,
    klant_id            INT             NOT NULL,

    duo_naam            VARCHAR(100)    NULL,
    duo_geboortedatum   DATE            NULL,
    duo_telefoonnummer  VARCHAR(20)     NULL,

    instructeur_id      INT             NOT NULL,
    les_id              INT             NOT NULL,
    locatie_id          INT             NOT NULL,

    datum_reservering   DATE            NOT NULL,
    tijd_reservering    TIME(4)         NOT NULL,
    totaal_bedrag       DECIMAL(6,2)    NOT NULL,
    les_status          VARCHAR(50)     DEFAULT 'In behandeling',
    reden_annulering    VARCHAR(500)    NULL,
    betaald             BIT             DEFAULT 0,

    DatumAangemaakt     DATETIME(6)     NOT NULL,
    DatumGewijzigd      DATETIME(6)     NOT NULL,
    
    FOREIGN KEY (instructeur_id) REFERENCES instructeur_acc(Id),
    FOREIGN KEY (klant_id)       REFERENCES klant_acc(Id),
    FOREIGN KEY (les_id)         REFERENCES lessen(Id),
    FOREIGN KEY (locatie_id)     REFERENCES locaties(Id)
) ENGINE=InnoDB;

-- Opmerking: De relatie met instructeur_id moet later worden bekeken.

-- step 03
-- **************************************************************
-- Doel : vullen tabel voor het testen lessen reserveringen
-- **************************************************************
-- versie  Datum        Auteur               Omschrijving
-- ******  *****        ******               ************
-- 01      28-04-2025   Mounir Balikane      Tabel reserveringen
-- **************************************************************
SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO reserveringen (
    klant_id,

    duo_naam,
    duo_geboortedatum,
    duo_telefoonnummer,

    instructeur_id,
    les_id,
    locatie_id,

    datum_reservering,
    tijd_reservering,
    totaal_bedrag,
    les_status,
    reden_annulering,
    betaald,

    DatumAangemaakt,
    DatumGewijzigd
) VALUES
    (2, NULL, NULL, NULL, 1, 1, 1, '2025-05-01', '14:30', 175.00, 'gepland', NULL, 1, SYSDATE(6), SYSDATE(6)),
    (2, 'hendrik', '1999-04-12', '06 12345678', 1, 3, 1, '2025-05-01', '15:00', 175.00, 'gepland', NULL, 1, SYSDATE(6), SYSDATE(6)),
    (2, 'hendrik', '1999-04-12', '06 12345678', 1, 3, 1, '2025-05-02', '15:00', 175.00, 'gepland', NULL, 0, SYSDATE(6), SYSDATE(6)),
    (2, NULL, NULL, NULL, 1, 1, 1, '2025-05-03', '15:00', 175.00, 'gepland', NULL, 0, SYSDATE(6), SYSDATE(6)),
    (2, 'hendrik', '1999-04-12', '06 12345678', 1, 2, 1, '2025-05-04', '12:00', 175.00, 'gepland', NULL, 1, SYSDATE(6), SYSDATE(6)),
    (2, 'hendrik', '1999-04-12', '06 12345678', 1, 4, 1, '2025-05-05', '12:00', 175.00, 'gepland', NULL, 0, SYSDATE(6), SYSDATE(6));

SET FOREIGN_KEY_CHECKS = 1;
