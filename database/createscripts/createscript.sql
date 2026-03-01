CREATE DATABASE IF NOT EXISTS BE_Opdracht4;
USE BE_Opdracht4;

DROP TABLE IF EXISTS ProductPerAllergeen;
DROP TABLE IF EXISTS ProductPerLeverancier;
DROP TABLE IF EXISTS Magazijn;
DROP TABLE IF EXISTS Leverancier;
DROP TABLE IF EXISTS Contact;
DROP TABLE IF EXISTS Allergeen;
DROP TABLE IF EXISTS Product;

CREATE TABLE Allergeen (
     Id                INT UNSIGNED     NOT NULL AUTO_INCREMENT
    ,Naam              VARCHAR(30)      NOT NULL
    ,Omschrijving      VARCHAR(100)     NOT NULL
    ,IsActief          BIT              NOT NULL DEFAULT 1
    ,Opmerkingen       VARCHAR(250)         NULL DEFAULT NULL
    ,DatumAangemaakt   DATETIME(6)      NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd    DATETIME(6)      NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
) ENGINE=InnoDB;

INSERT INTO Allergeen (Naam, Omschrijving) VALUES
     ('Gluten',       'Dit product bevat gluten')
    ,('Gelatine',     'Dit product bevat gelatine')
    ,('AZO-kleurstof','Dit product bevat AZO-kleurstof')
    ,('Lactose',      'Dit product bevat lactose')
    ,('Soja',         'Dit product bevat soja');

CREATE TABLE Product (
     Id               INT UNSIGNED     NOT NULL AUTO_INCREMENT
    ,Naam             VARCHAR(100)     NOT NULL
    ,Barcode          VARCHAR(13)      NOT NULL
    ,IsActief         BIT              NOT NULL DEFAULT 1
    ,Opmerkingen      VARCHAR(250)         NULL DEFAULT NULL
    ,DatumAangemaakt  DATETIME(6)      NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd   DATETIME(6)      NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
) ENGINE=InnoDB;

INSERT INTO Product (Naam, Barcode, IsActief) VALUES
     ('Mintnopjes',      '8719587231278', 1)
    ,('Schoolkrijt',     '8719587326713', 1)
    ,('Honingdrop',      '8719587327836', 1)
    ,('Zure Beren',      '8719587321441', 1)
    ,('Cola Flesjes',    '8719587321237', 1)
    ,('Turtles',         '8719587322245', 1)
    ,('Witte Muizen',    '8719587328256', 1)
    ,('Reuzen Slangen',  '8719587325641', 1)
    ,('Zoute Rijen',     '8719587322739', 1)
    ,('Winegums',        '8719587327527', 1)
    ,('Drop Munten',     '8719587322345', 1)
    ,('Kruis Drop',      '8719587322265', 1)
    ,('Zoute Ruitjes',   '8719587323256', 1)
    ,('Drop ninja''s',   '8719587323277', 1);

CREATE TABLE Magazijn (
     Id                   INT UNSIGNED      NOT NULL AUTO_INCREMENT
    ,ProductId            INT UNSIGNED      NOT NULL
    ,VerpakkingsEenheid   DECIMAL(4,1)      NOT NULL
    ,AantalAanwezig       SMALLINT UNSIGNED     NULL DEFAULT NULL
    ,IsActief             BIT               NOT NULL DEFAULT 1
    ,Opmerkingen          VARCHAR(250)          NULL DEFAULT NULL
    ,DatumAangemaakt      DATETIME(6)       NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd       DATETIME(6)       NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
    ,CONSTRAINT FK_Magazijn_ProductId FOREIGN KEY (ProductId) REFERENCES Product(Id)
) ENGINE=InnoDB;

INSERT INTO Magazijn (ProductId, VerpakkingsEenheid, AantalAanwezig) VALUES
     (1,  5,    453)
    ,(2,  2.5,  400)
    ,(3,  5,    1)
    ,(4,  1,    800)
    ,(5,  3,    234)
    ,(6,  2,    345)
    ,(7,  1,    795)
    ,(8,  10,   233)
    ,(9,  2.5,  123)
    ,(10, 3,    NULL)
    ,(11, 2,    367)
    ,(12, 1,    467)
    ,(13, 5,    20);

CREATE TABLE Contact (
     Id               INT UNSIGNED     NOT NULL AUTO_INCREMENT
    ,Straat           VARCHAR(60)      NOT NULL
    ,Huisnummer       VARCHAR(10)      NOT NULL
    ,Postcode         VARCHAR(10)      NOT NULL
    ,Stad             VARCHAR(40)      NOT NULL
    ,IsActief         BIT              NOT NULL DEFAULT 1
    ,Opmerkingen      VARCHAR(250)         NULL DEFAULT NULL
    ,DatumAangemaakt  DATETIME(6)      NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd   DATETIME(6)      NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
) ENGINE=InnoDB;

INSERT INTO Contact (Straat, Huisnummer, Postcode, Stad) VALUES
     ('Van Gilslaan',          '34',  '1045CB', 'Hilvarenbeek')
    ,('Den Dolderpad',         '2',   '1067RC', 'Utrecht')
    ,('Fredo Raalteweg',       '257', '1236OP', 'Nijmegen')
    ,('Bertrand Russellhof',   '21',  '2034AP', 'Den Haag')
    ,('Leon van Bonstraat',    '213', '145XC',  'Lunteren')
    ,('Bea van Lingenlaan',    '234', '2197FG', 'Sint Pancras');

CREATE TABLE Leverancier (
     Id                  INT UNSIGNED     NOT NULL AUTO_INCREMENT
    ,Naam                VARCHAR(60)      NOT NULL
    ,Contactpersoon      VARCHAR(60)      NOT NULL
    ,Leveranciernummer   VARCHAR(11)      NOT NULL
    ,Mobiel              VARCHAR(20)      NOT NULL
    ,ContactId           INT UNSIGNED         NULL DEFAULT NULL
    ,IsActief            BIT              NOT NULL DEFAULT 1
    ,Opmerkingen         VARCHAR(250)         NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6)      NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd      DATETIME(6)      NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
    ,CONSTRAINT FK_Leverancier_ContactId FOREIGN KEY (ContactId) REFERENCES Contact(Id)
) ENGINE=InnoDB;

INSERT INTO Leverancier (Naam, Contactpersoon, Leveranciernummer, Mobiel, ContactId) VALUES
     ('Venco',          'Bert van Linge',    'L1029384719', '06-28493827', 1)
    ,('Astra Sweets',   'Jasper del Monte',  'L1029284315', '06-39398734', 2)
    ,('Haribo',         'Sven Stalman',      'L1029324748', '06-24383291', 3)
    ,('Basset',         'Joyce Stelterberg', 'L1023845773', '06-48293823', 4)
    ,('De Bron',        'Remco Veenstra',    'L1023857736', '06-34291234', 5)
    ,('Quality Street', 'Johan Nooij',       'L1029234586', '06-23458456', 6)
    ,('Hom Ken Food',   'Hom Ken',           'L1029234599', '06-23458477', NULL);

CREATE TABLE ProductPerLeverancier (
     Id                           INT UNSIGNED     NOT NULL AUTO_INCREMENT
    ,LeverancierId                INT UNSIGNED     NOT NULL
    ,ProductId                    INT UNSIGNED     NOT NULL
    ,DatumLevering                DATE             NOT NULL
    ,Aantal                       INT UNSIGNED     NOT NULL
    ,DatumEerstVolgendeLevering   DATE                 NULL DEFAULT NULL
    ,IsActief                     BIT              NOT NULL DEFAULT 1
    ,Opmerkingen                  VARCHAR(250)         NULL DEFAULT NULL
    ,DatumAangemaakt              DATETIME(6)      NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd               DATETIME(6)      NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
    ,CONSTRAINT FK_PPL_LeverancierId FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id)
    ,CONSTRAINT FK_PPL_ProductId     FOREIGN KEY (ProductId)     REFERENCES Product(Id)
) ENGINE=InnoDB;

INSERT INTO ProductPerLeverancier (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering) VALUES
     (1, 1,  '2023-04-09', 23, '2023-04-16')
    ,(1, 1,  '2023-04-18', 21, '2023-04-25')
    ,(1, 2,  '2023-04-09', 12, '2023-04-16')
    ,(1, 3,  '2023-04-10', 11, '2023-04-17')
    ,(2, 4,  '2023-04-14', 16, '2023-04-21')
    ,(2, 4,  '2023-04-21', 23, '2023-04-28')
    ,(2, 5,  '2023-04-14', 45, '2023-04-21')
    ,(2, 6,  '2023-04-14', 30, '2023-04-21')
    ,(3, 7,  '2023-04-12', 12, '2023-04-19')
    ,(3, 7,  '2023-04-19', 23, '2023-04-26')
    ,(3, 8,  '2023-04-10', 12, '2023-04-17')
    ,(3, 9,  '2023-04-11', 1,  '2023-04-18')
    ,(4, 10, '2023-04-16', 24, '2023-04-30')
    ,(5, 11, '2023-04-10', 47, '2023-04-17')
    ,(5, 11, '2023-04-19', 60, '2023-04-26')
    ,(5, 12, '2023-04-11', 45, NULL)
    ,(5, 13, '2023-04-12', 23, NULL)
    ,(7, 14, '2023-04-14', 20, NULL);

CREATE TABLE ProductPerAllergeen (
     Id               INT UNSIGNED     NOT NULL AUTO_INCREMENT
    ,ProductId        INT UNSIGNED     NOT NULL
    ,AllergeenId      INT UNSIGNED     NOT NULL
    ,IsActief         BIT              NOT NULL DEFAULT 1
    ,Opmerkingen      VARCHAR(250)         NULL DEFAULT NULL
    ,DatumAangemaakt  DATETIME(6)      NOT NULL DEFAULT NOW(6)
    ,DatumGewijzigd   DATETIME(6)      NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6)
    ,PRIMARY KEY (Id)
    ,CONSTRAINT FK_PPA_ProductId   FOREIGN KEY (ProductId)   REFERENCES Product(Id)
    ,CONSTRAINT FK_PPA_AllergeenId FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id)
) ENGINE=InnoDB;

INSERT INTO ProductPerAllergeen (ProductId, AllergeenId) VALUES
     (1,  2)
    ,(1,  1)
    ,(1,  3)
    ,(3,  4)
    ,(6,  5)
    ,(9,  2)
    ,(9,  5)
    ,(10, 2)
    ,(12, 4)
    ,(13, 1)
    ,(13, 4)
    ,(13, 5)
    ,(14, 5);