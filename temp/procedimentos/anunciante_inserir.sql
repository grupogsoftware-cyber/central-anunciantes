USE octum_supera;

DROP PROCEDURE IF EXISTS anunciante_inserir;

CREATE PROCEDURE anunciante_inserir
(
    IN p_tipo_anunciante_id tinyint(3)
   ,IN p_usuario varchar(40)
   ,IN p_senha char(60)
   ,OUT p_msg varchar(50)
   ,OUT p_insert_id int(11)
)
BEGIN
    SET p_insert_id = -1;

    IF (SELECT COUNT(*)
        FROM anunciante
        WHERE usuario = p_usuario) > 0 THEN
        SET p_msg = 'db_user_already_exists';
    ELSE
        INSERT anunciante (tipo_anunciante_id, usuario, senha, ativo, data_criacao)
        VALUES (p_tipo_anunciante_id, p_usuario, p_senha, 1, UNIX_TIMESTAMP());

        SET p_insert_id = LAST_INSERT_ID();
    END IF;
END;
