USE octum_supera;

DROP PROCEDURE IF EXISTS contato_remover;

CREATE PROCEDURE contato_remover
(
    IN p_contato_id int(11)
   ,IN p_dono_contato tinyint(1) -- 0: Anunciante; 1: Vitrine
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

    IF p_dono_contato = 0 THEN
        DELETE
        FROM rel_anunciante_contato
        WHERE contato_id = p_contato_id;
    ELSE
        DELETE
        FROM rel_vitrine_contato
        WHERE contato_id = p_contato_id;
    END IF;

    DELETE
    FROM contato
    WHERE id = p_contato_id;

    SET p_msg = 'db_success_contact_delete';

    COMMIT;
END
