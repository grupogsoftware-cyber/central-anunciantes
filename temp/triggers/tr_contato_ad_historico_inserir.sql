USE octum_supera;

DROP TRIGGER IF EXISTS tr_contato_ad_historico_inserir;

CREATE TRIGGER tr_contato_ad_historico_inserir AFTER DELETE ON contato FOR EACH ROW
BEGIN
    INSERT historico_contato (id, tipo_contato_id, valor, data_criacao, data_remocao)
    VALUES (OLD.id, OLD.tipo_contato_id, OLD.valor, OLD.data_criacao, UNIX_TIMESTAMP());
END
