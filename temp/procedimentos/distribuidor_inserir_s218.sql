USE octum_supera;

DROP PROCEDURE IF EXISTS distribuidor_inserir_s218;

CREATE PROCEDURE distribuidor_inserir_s218
(
    IN p_nome varchar(300)
   ,IN p_usuario varchar(45)
   ,IN p_senha char(60)
   ,IN p_cpf bigint(11)
   ,IN p_data_nascimento int(11)
   ,IN p_patrocinador_s218_id int(11)
   ,IN p_s218_id int(11)
   ,IN p_endereco varchar(300)
   ,IN p_bairro varchar(100)
   ,IN p_numero varchar(45)
   ,IN p_complemento varchar(200)
   ,IN p_cep char(9)
   ,IN p_email varchar(512)
   ,IN p_telefone varchar(512)
   ,IN p_celular varchar(512)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_patrocinador_id, v_distribuidor_id, v_contato_id int(11);
    DECLARE v_cidade_id smallint(5);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    IF (SELECT COUNT(*)
        FROM distribuidor
        WHERE usuario = p_usuario
            OR s218_id = p_s218_id) > 0 THEN
        SET p_msg = 'db_distributor_already_exists';
    ELSE
        SELECT id
        INTO v_patrocinador_id
        FROM distribuidor
        WHERE s218_id = p_patrocinador_s218_id;

        IF v_patrocinador_id IS NULL THEN
            SET p_msg = 'db_distributor_sponsor_does_not_exist';
        ELSE
            SELECT id_cidade
            INTO v_cidade_id
            FROM correio.tend_endereco
            WHERE cep = p_cep;

            INSERT distribuidor (nome, usuario, senha, cpf, data_nascimento, patrocinador_id, s218_id, cidade_id, endereco, bairro, numero, complemento, cep, ativo,
                data_ativacao, data_criacao)
            VALUES (p_nome, p_usuario, p_senha, p_cpf, p_data_nascimento, v_patrocinador_id, p_s218_id, v_cidade_id, p_endereco, p_bairro, p_numero,
                CASE WHEN p_complemento = '' THEN NULL ELSE p_complemento END, p_cep, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

            SET v_distribuidor_id = LAST_INSERT_ID();

            INSERT contato (tipo_contato_id, valor, data_criacao)
            VALUES (1, p_email, UNIX_TIMESTAMP());
            SET v_contato_id = LAST_INSERT_ID();
            INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
            VALUES (v_distribuidor_id, v_contato_id);

            INSERT contato (tipo_contato_id, valor, data_criacao)
            VALUES (2, p_telefone, UNIX_TIMESTAMP());
            SET v_contato_id = LAST_INSERT_ID();
            INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
            VALUES (v_distribuidor_id, v_contato_id);

            INSERT contato (tipo_contato_id, valor, data_criacao)
            VALUES (15, p_celular, UNIX_TIMESTAMP());
            SET v_contato_id = LAST_INSERT_ID();
            INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
            VALUES (v_distribuidor_id, v_contato_id);

            SET p_msg = 'db_success_distributor_insert';
        END IF;
    END IF;

    COMMIT;
END
