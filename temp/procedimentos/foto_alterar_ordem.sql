USE octum_supera;

DROP PROCEDURE IF EXISTS foto_alterar_ordem;

CREATE PROCEDURE foto_alterar_ordem
(
    IN p_vitrine_id int(11)
   ,IN p_foto_id int(11)
   ,IN p_ordem_old tinyint(3)
   ,IN p_ordem_new tinyint(3)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_aux, v_ordem_min, v_ordem_max tinyint(3);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    IF p_ordem_old = p_ordem_new OR (p_ordem_old NOT BETWEEN 0 AND 23) OR (p_ordem_new NOT BETWEEN 0 AND 23) THEN
        SET p_msg = 'db_incorrect_order_values';
    ELSE
        IF p_ordem_old < p_ordem_new THEN
            SET v_aux = -1;
            SET v_ordem_min = p_ordem_old;
            SET v_ordem_max = p_ordem_new;
        ELSE
            SET v_aux = 1;
            SET v_ordem_min = p_ordem_new;
            SET v_ordem_max = p_ordem_old;
        END IF;
        
        UPDATE foto f
            INNER JOIN (SELECT id
                        FROM foto
                        WHERE vitrine_id = p_vitrine_id
                            AND ordem BETWEEN v_ordem_min AND v_ordem_max
                            AND ordem <> p_ordem_old
                        ORDER BY ordem ASC) aux ON f.id = aux.id
        SET f.ordem = f.ordem + v_aux;
    
        UPDATE foto
        SET ordem = p_ordem_new
        WHERE id = p_foto_id;
    
        SET p_msg = 'db_success_photo_order_altered';
    END IF;

    COMMIT;
END
