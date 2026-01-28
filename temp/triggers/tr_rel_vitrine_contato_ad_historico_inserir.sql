USE octum_supera;

DROP TRIGGER IF EXISTS tr_rel_vitrine_contato_ad_historico_inserir;

CREATE TRIGGER tr_rel_vitrine_contato_ad_historico_inserir AFTER DELETE ON rel_vitrine_contato FOR EACH ROW
BEGIN
    INSERT historico_rel_vitrine_contato (vitrine_id, contato_id, data_remocao)
    VALUES (OLD.vitrine_id, OLD.contato_id, UNIX_TIMESTAMP());
END
