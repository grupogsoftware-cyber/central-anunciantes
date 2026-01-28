USE octum_supera;

DROP TRIGGER IF EXISTS tr_parceiro_ad_historico_inserir;

CREATE TRIGGER tr_parceiro_ad_historico_inserir AFTER DELETE ON parceiro FOR EACH ROW
BEGIN
    INSERT historico_parceiro (id, vitrine_id, imagem, data_criacao, data_remocao)
    VALUES (OLD.id, OLD.vitrine_id, OLD.imagem, OLD.data_criacao, UNIX_TIMESTAMP());
END
