USE octum_supera;

DROP TRIGGER IF EXISTS tr_rel_anunciante_contato_ad_historico_inserir;

CREATE TRIGGER tr_rel_anunciante_contato_ad_historico_inserir AFTER DELETE ON rel_anunciante_contato FOR EACH ROW
BEGIN
    INSERT historico_rel_anunciante_contato (anunciante_id, contato_id, data_remocao)
    VALUES (OLD.anunciante_id, OLD.contato_id, UNIX_TIMESTAMP());
END
