CREATE PROCEDURE sp_user_reservar
    @username VARCHAR(50),
    @code VARCHAR(20)
AS
BEGIN
    SET NOCOUNT ON;

    BEGIN TRY
        -- Insertar la reserva
        INSERT INTO reservas (username, pista_code)
        VALUES (@username, @code);

        -- Retornamos el XML limpio
        SELECT (
            SELECT 'Reserva realizada correctamente' AS Result, 
                   @username AS Usuario, 
                   @code AS Pista 
            FOR XML PATH('Response')
        ) AS ResultXML;

    END TRY
    BEGIN CATCH
        SELECT (
            SELECT 'Error al realizar la reserva: ' + ERROR_MESSAGE() AS Result 
            FOR XML PATH('Response')
        ) AS ResultXML;
    END CATCH
END
GO