USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS cadastro_fisico;

CREATE PROCEDURE cadastro_fisico
(
    IN p_usuario varchar(40)
   ,IN p_senha char(60)
   ,IN p_nome varchar(200)
   ,IN p_cpf bigint(11)
   ,IN p_data_nascimento int(11)
   ,IN p_nome_exibicao varchar(200)
   ,IN p_codigo char(32)
   ,IN p_telefone varchar(512)
   ,IN p_celular varchar(512)
   ,IN p_email varchar(512)
   ,IN p_uri varchar(250)
   ,OUT p_msg varchar(50)
)
SP:BEGIN
    DECLARE v_codigo_id, v_contato_id int(11);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SET p_msg = verificar_codigo(p_codigo);

    IF p_msg = '' THEN
        SELECT id
        INTO v_codigo_id
        FROM codigo
        WHERE codigo = p_codigo;

        CALL anunciante_inserir(1, p_usuario, p_senha, @v_msg, @v_anunciante_id);

        IF @v_anunciante_id = -1 THEN
            SET p_msg = @v_msg;
        ELSE
            CALL pessoa_fisica_inserir(@v_anunciante_id, p_nome, p_cpf, p_data_nascimento, p_nome_exibicao, @v_msg, @v_erro);

            IF @v_erro = 1 THEN
                ROLLBACK;
                SET p_msg = @v_msg;
                LEAVE SP;
            ELSE
                CALL vitrine_inserir(v_codigo_id, @v_anunciante_id, p_uri);

                INSERT contato (tipo_contato_id, valor, data_criacao)
                VALUES (2, p_telefone, UNIX_TIMESTAMP());
                SET v_contato_id = LAST_INSERT_ID();
                INSERT rel_anunciante_contato (anunciante_id, contato_id)
                VALUES (@v_anunciante_id, v_contato_id);

                INSERT contato (tipo_contato_id, valor, data_criacao)
                VALUES (15, p_celular, UNIX_TIMESTAMP());
                SET v_contato_id = LAST_INSERT_ID();
                INSERT rel_anunciante_contato (anunciante_id, contato_id)
                VALUES (@v_anunciante_id, v_contato_id);

                INSERT contato (tipo_contato_id, valor, data_criacao)
                VALUES (1, p_email, UNIX_TIMESTAMP());
                SET v_contato_id = LAST_INSERT_ID();
                INSERT rel_anunciante_contato (anunciante_id, contato_id)
                VALUES (@v_anunciante_id, v_contato_id);

                UPDATE codigo
                SET data_ativacao = UNIX_TIMESTAMP()
                WHERE id = v_codigo_id;

                SET p_msg = 'db_success_physical_register';

                SELECT @v_anunciante_id anunciante_id;
            END IF;
        END IF;        
    END IF;

    COMMIT;
END
