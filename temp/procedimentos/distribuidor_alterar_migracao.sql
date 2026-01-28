USE octum_supera;

DROP PROCEDURE IF EXISTS distribuidor_alterar_migracao;

CREATE PROCEDURE distribuidor_alterar_migracao
(
    IN p_s218_id int(11)
   ,IN p_patrocinador_id int(11)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    UPDATE distribuidor d
        INNER JOIN distribuidor d1 ON p_patrocinador_id = d1.s218_id
    SET d.patrocinador_id = d1.id
    WHERE d.s218_id = p_s218_id;

    SET p_msg = 'db_success_distributor_update';

    COMMIT;
END
