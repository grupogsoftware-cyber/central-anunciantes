USE octum_supera;

DROP PROCEDURE IF EXISTS contato_inserir;

CREATE PROCEDURE contato_inserir
(
    IN p_dono_id int(11)
   ,IN p_tipo_contato_id tinyint(3)
   ,IN p_valor varchar(512)
   ,IN p_dono_contato tinyint(1) -- 0: Anunciante; 1: Vitrine
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_contato_id, v_contagem, v_max int(11);
    DECLARE v_telefone, v_existe tinyint(1);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT telefone
    INTO v_telefone
    FROM tipo_contato
    WHERE id = p_tipo_contato_id;

    IF v_telefone IS NULL THEN
        SET p_msg = 'db_invalid_contact_type_id';
    ELSE
        IF p_dono_contato = 0 THEN
            IF v_telefone = 0 THEN
                SELECT COUNT(*), 1, 0
                INTO v_contagem, v_max, v_existe
                FROM rel_anunciante_contato rac
                    INNER JOIN anunciante a ON rac.anunciante_id = a.id
                    INNER JOIN contato c ON rac.contato_id = c.id
                    INNER JOIN tipo_contato tc ON c.tipo_contato_id = tc.id
                WHERE a.id = p_dono_id
                    AND tc.id = p_tipo_contato_id;
            ELSE
                SELECT COUNT(*), 2, IF (c.valor = p_valor, 1, 0)
                INTO v_contagem, v_max, v_existe
                FROM rel_anunciante_contato rac
                    INNER JOIN anunciante a ON rac.anunciante_id = a.id
                    INNER JOIN contato c ON rac.contato_id = c.id
                    INNER JOIN tipo_contato tc ON c.tipo_contato_id = tc.id
                WHERE a.id = p_dono_id
                    AND tc.telefone = 1;
            END IF;
        ELSE
            IF v_telefone = 0 THEN
                SELECT COUNT(*), 1, 0
                INTO v_contagem, v_max, v_existe
                FROM rel_vitrine_contato rvc
                    INNER JOIN vitrine v ON rvc.vitrine_id = v.id
                    INNER JOIN contato c ON rvc.contato_id = c.id
                    INNER JOIN tipo_contato tc ON c.tipo_contato_id = tc.id
                WHERE v.id = p_dono_id
                    AND tc.id = p_tipo_contato_id;
            ELSE
                SELECT COUNT(*), 5, IF (c.valor = p_valor, 1, 0)
                INTO v_contagem, v_max, v_existe
                FROM rel_vitrine_contato rvc
                    INNER JOIN vitrine v ON rvc.vitrine_id = v.id
                    INNER JOIN contato c ON rvc.contato_id = c.id
                    INNER JOIN tipo_contato tc ON c.tipo_contato_id = tc.id
                WHERE v.id = p_dono_id
                    AND tc.telefone = 1;
            END IF;
        END IF;
    
        IF v_contagem >= v_max THEN
            SET p_msg = 'db_max_contact_number';
        ELSEIF v_existe = 1 THEN
            SET p_msg = 'db_contact_already_exists';
        ELSE
            INSERT contato (tipo_contato_id, valor, data_criacao)
            VALUES (p_tipo_contato_id, p_valor, UNIX_TIMESTAMP());
            
            SET v_contato_id = LAST_INSERT_ID();
        
            IF p_dono_contato = 0 THEN
                INSERT rel_anunciante_contato (anunciante_id, contato_id)
                VALUES (p_dono_id, v_contato_id);
            ELSE
                INSERT rel_vitrine_contato (vitrine_id, contato_id)
                VALUES (p_dono_id, v_contato_id);
            END IF;
    
            SET p_msg = 'db_success_contact_insert';
        END IF;
    END IF;

    COMMIT;
END
