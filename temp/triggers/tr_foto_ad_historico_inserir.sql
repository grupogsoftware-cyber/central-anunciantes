USE octum_supera;

DROP TRIGGER IF EXISTS tr_foto_ad_historico_inserir;

CREATE TRIGGER tr_foto_ad_historico_inserir AFTER DELETE ON foto FOR EACH ROW
BEGIN
    INSERT historico_foto (id, vitrine_id, imagem, descricao, ordem, data_criacao, data_remocao)
    VALUES (OLD.id, OLD.vitrine_id, OLD.imagem, OLD.descricao, OLD.ordem, OLD.data_criacao, UNIX_TIMESTAMP());
END
