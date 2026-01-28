USE octum_supera;

DROP TRIGGER IF EXISTS tr_rel_vitrine_forma_pagamento_ad_historico_inserir;

CREATE TRIGGER tr_rel_vitrine_forma_pagamento_ad_historico_inserir AFTER DELETE ON rel_vitrine_forma_pagamento FOR EACH ROW
BEGIN
    INSERT historico_rel_vitrine_forma_pagamento (vitrine_id, forma_pagamento_id, data_remocao)
    VALUES (OLD.vitrine_id, OLD.forma_pagamento_id, UNIX_TIMESTAMP());
END
