USE octum_supera;

DROP PROCEDURE IF EXISTS pessoa_fisica_inserir;

CREATE PROCEDURE pessoa_fisica_inserir
(
    IN p_anunciante_id int(11)
   ,IN p_nome varchar(200)
   ,IN p_cpf bigint(11)
   ,IN p_data_nascimento int(11)
   ,IN p_nome_exibicao varchar(200)
   ,OUT p_msg varchar(50)
   ,OUT p_erro tinyint(1)
)
BEGIN
    SET p_erro = 1;

    IF (SELECT COUNT(*)
        FROM pessoa_fisica
        WHERE cpf = p_cpf) > 0 THEN
        SET p_msg = 'db_cpf_already_exists';
    ELSE
        INSERT pessoa_fisica (anunciante_id, nome, cpf, data_nascimento, nome_exibicao, data_criacao)
        VALUES (p_anunciante_id, p_nome, p_cpf, p_data_nascimento, p_nome_exibicao, UNIX_TIMESTAMP());

        SET p_erro = 0;
    END IF;
END
