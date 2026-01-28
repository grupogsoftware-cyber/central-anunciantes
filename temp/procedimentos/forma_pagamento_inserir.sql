USE octum_supera;

DROP PROCEDURE IF EXISTS forma_pagamento_inserir;

CREATE PROCEDURE forma_pagamento_inserir
(
    IN p_vitrine_id int(11)
   ,IN p_forma_pagamento_id tinyint(3)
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

    INSERT rel_vitrine_forma_pagamento (vitrine_id, forma_pagamento_id)
    VALUES (p_vitrine_id, p_forma_pagamento_id);

    SET p_msg = 'db_success_payment_method_insert';

    COMMIT;
END
