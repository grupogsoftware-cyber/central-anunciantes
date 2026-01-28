USE octum_supera;

DROP PROCEDURE IF EXISTS forma_pagamento_remover;

CREATE PROCEDURE forma_pagamento_remover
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

    DELETE
    FROM rel_vitrine_forma_pagamento
    WHERE vitrine_id = p_vitrine_id
        AND forma_pagamento_id = p_forma_pagamento_id;

    SET p_msg = 'db_success_payment_method_delete';

    COMMIT;
END
