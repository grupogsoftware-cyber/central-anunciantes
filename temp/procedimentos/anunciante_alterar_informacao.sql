USE octum_supera;

DROP PROCEDURE IF EXISTS anunciante_alterar_informacao;

CREATE PROCEDURE anunciante_alterar_informacao
(
    IN p_anunciante_id int(11)
   ,IN p_cidade_id smallint(5)
   ,IN p_endereco varchar(200)
   ,IN p_bairro varchar(100)
   ,IN p_numero varchar(30)
   ,IN p_complemento varchar(200)
   ,IN p_cep char(9)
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

    UPDATE anunciante
    SET
        cidade_id = p_cidade_id
       ,endereco = p_endereco
       ,bairro = p_bairro
       ,numero = p_numero
       ,complemento = p_complemento
       ,cep = p_cep
    WHERE id = p_anunciante_id;

    SET p_msg = 'db_success_alter_user_info';

    COMMIT;
END
