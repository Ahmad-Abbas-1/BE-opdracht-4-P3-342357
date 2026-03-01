USE BE_Opdracht4;

DROP PROCEDURE IF EXISTS SP_GetAllergenen;
DELIMITER $$
CREATE PROCEDURE SP_GetAllergenen()
BEGIN
    SELECT Id, Naam, Omschrijving
    FROM Allergeen
    WHERE IsActief = 1
    ORDER BY Naam ASC;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS SP_GetAllergeenById;
DELIMITER $$
CREATE PROCEDURE SP_GetAllergeenById(IN p_Id INT UNSIGNED)
BEGIN
    SELECT Id, Naam, Omschrijving
    FROM Allergeen
    WHERE Id = p_Id AND IsActief = 1;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS SP_CreateAllergeen;
DELIMITER $$
CREATE PROCEDURE SP_CreateAllergeen(
    IN p_Naam        VARCHAR(30),
    IN p_Omschrijving VARCHAR(100)
)
BEGIN
    INSERT INTO Allergeen (Naam, Omschrijving)
    VALUES (p_Naam, p_Omschrijving);

    SELECT LAST_INSERT_ID() AS new_id;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS SP_UpdateAllergeen;
DELIMITER $$
CREATE PROCEDURE SP_UpdateAllergeen(
    IN p_Id           INT UNSIGNED,
    IN p_Naam         VARCHAR(30),
    IN p_Omschrijving VARCHAR(100)
)
BEGIN
    UPDATE Allergeen
    SET Naam         = p_Naam,
        Omschrijving = p_Omschrijving
    WHERE Id = p_Id AND IsActief = 1;

    SELECT ROW_COUNT() AS affected;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS SP_DeleteAllergeen;
DELIMITER $$
CREATE PROCEDURE SP_DeleteAllergeen(IN p_Id INT UNSIGNED)
BEGIN
    UPDATE Allergeen
    SET IsActief = 0
    WHERE Id = p_Id;

    SELECT ROW_COUNT() AS affected;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzicht;
DELIMITER $$
CREATE PROCEDURE sp_GetLeveranciersOverzicht()
BEGIN
    SELECT
        l.Id,
        l.Naam,
        l.Contactpersoon,
        l.Leveranciernummer,
        l.Mobiel,
        COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier ppl ON ppl.LeverancierId = l.Id
    WHERE l.IsActief = 1
    GROUP BY l.Id, l.Naam, l.Contactpersoon, l.Leveranciernummer, l.Mobiel
    ORDER BY l.Naam ASC;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeverancierProducten;
DELIMITER $$
CREATE PROCEDURE sp_GetLeverancierProducten(IN p_LeverancierId INT UNSIGNED)
BEGIN
    SELECT
        p.Id           AS ProductId,
        p.Naam         AS ProductNaam,
        p.Barcode,
        MAX(ppl.DatumLevering)              AS LaatsteLevering,
        MAX(ppl.DatumEerstVolgendeLevering) AS EerstVolgendeLevering,
        SUM(ppl.Aantal)                     AS TotaalGeleverd
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON p.Id = ppl.ProductId
    WHERE ppl.LeverancierId = p_LeverancierId
      AND ppl.IsActief = 1
    GROUP BY p.Id, p.Naam, p.Barcode
    ORDER BY p.Naam ASC;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_AddProductLevering;
DELIMITER $$
CREATE PROCEDURE sp_AddProductLevering(
    IN  p_LeverancierId             INT UNSIGNED,
    IN  p_ProductId                 INT UNSIGNED,
    IN  p_Aantal                    INT UNSIGNED,
    IN  p_DatumEerstVolgendeLevering DATE,
    OUT p_IsActief                  TINYINT,
    OUT p_Success                   TINYINT
)
BEGIN
    SELECT IsActief INTO p_IsActief
    FROM Product
    WHERE Id = p_ProductId;

    IF p_IsActief = 1 THEN
        INSERT INTO ProductPerLeverancier
            (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering)
        VALUES
            (p_LeverancierId, p_ProductId, CURDATE(), p_Aantal, p_DatumEerstVolgendeLevering);

        SET p_Success = 1;
    ELSE
        SET p_Success = 0;
    END IF;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS SP_GetProductenMetAllergeen;
DELIMITER $$
CREATE PROCEDURE SP_GetProductenMetAllergeen(IN p_AllergeenId INT UNSIGNED)
BEGIN
    SELECT
        p.Id          AS ProductId,
        p.Naam        AS ProductNaam,
        a.Id          AS AllergeenId,
        a.Naam        AS AllergeenNaam,
        a.Omschrijving AS AllergeenOmschrijving,
        COALESCE(m.AantalAanwezig, 0) AS AantalAanwezig,
        (
            SELECT ppl2.LeverancierId
            FROM ProductPerLeverancier ppl2
            WHERE ppl2.ProductId = p.Id AND ppl2.IsActief = 1
            ORDER BY ppl2.DatumLevering DESC
            LIMIT 1
        ) AS LeverancierId
    FROM ProductPerAllergeen ppa
    INNER JOIN Product   p ON p.Id  = ppa.ProductId
    INNER JOIN Allergeen a ON a.Id  = ppa.AllergeenId
    LEFT  JOIN Magazijn  m ON m.ProductId = p.Id AND m.IsActief = 1
    WHERE p.IsActief  = 1
      AND a.IsActief  = 1
      AND ppa.IsActief = 1
      AND (p_AllergeenId IS NULL OR a.Id = p_AllergeenId)
    ORDER BY p.Naam ASC;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS SP_GetLeverancierVanProduct;
DELIMITER $$
CREATE PROCEDURE SP_GetLeverancierVanProduct(IN p_ProductId INT UNSIGNED)
BEGIN
    SELECT
        l.Id            AS LeverancierId,
        l.Naam          AS LeverancierNaam,
        l.Contactpersoon,
        l.Mobiel,
        c.Stad,
        c.Straat,
        c.Huisnummer,
        c.Postcode,
        l.ContactId
    FROM ProductPerLeverancier ppl
    INNER JOIN Leverancier l ON l.Id = ppl.LeverancierId
    LEFT  JOIN Contact     c ON c.Id = l.ContactId
    WHERE ppl.ProductId = p_ProductId
      AND ppl.IsActief  = 1
      AND l.IsActief    = 1
    ORDER BY ppl.DatumLevering DESC
    LIMIT 1;
END$$
DELIMITER ;