USE octum_supera;

DROP PROCEDURE IF EXISTS foto_remover;

CREATE PROCEDURE foto_remover
(
    IN p_vitrine_id int(11)
   ,IN p_foto_id int(11)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_imagem varchar(277);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT imagem
    INTO v_imagem
    FROM foto
    WHERE id = p_foto_id;

    DELETE
    FROM foto
    WHERE id = p_foto_id;

    UPDATE foto f
        INNER JOIN (SELECT id
                    FROM foto
                    WHERE vitrine_id = p_vitrine_id
                    ORDER BY ordem ASC) aux ON f.id = aux.id
        JOIN (SELECT @linha := -1) o
    SET f.ordem = @linha := @linha + 1;

    SELECT v_imagem localizacao;

    SET p_msg = 'db_success_photo_delete';

    COMMIT;
END
