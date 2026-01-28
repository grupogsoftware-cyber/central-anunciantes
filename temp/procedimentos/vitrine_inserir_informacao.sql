USE octum_supera;

DROP PROCEDURE IF EXISTS vitrine_inserir_informacao;

CREATE PROCEDURE vitrine_inserir_informacao
(
    IN p_anunciante_id int(11)
   ,IN p_categoria_id smallint(5)
   ,IN p_cidade_id smallint(5)
   ,IN p_endereco varchar(200)
   ,IN p_bairro varchar(100)
   ,IN p_numero varchar(30)
   ,IN p_complemento varchar(200)
   ,IN p_cep char(9)
   ,IN p_adulto tinyint(1)
   ,IN p_visualizar_endereco tinyint(1)
   ,IN p_descricao varchar(300)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_vitrine_id int(11);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT id
    INTO v_vitrine_id
    FROM vitrine
    WHERE anunciante_id = p_anunciante_id;

    IF v_vitrine_id IS NULL THEN
        SET p_msg = 'db_invalid_showcase';
    ELSE
        UPDATE vitrine
        SET
            categoria_id = p_categoria_id
           ,cidade_id = p_cidade_id
           ,endereco = p_endereco
           ,bairro = p_bairro
           ,numero = p_numero
           ,complemento = p_complemento
           ,cep = p_cep
           ,adulto = p_adulto
           ,visualizar_endereco = p_visualizar_endereco
           ,descricao = p_descricao
        WHERE id = v_vitrine_id;

        SET p_msg = 'db_success_showcase_update';
    END IF;

    COMMIT;
END
