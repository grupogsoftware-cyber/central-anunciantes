USE octum_supera;

DROP TRIGGER IF EXISTS tr_video_ad_historico_inserir;

CREATE TRIGGER tr_video_ad_historico_inserir AFTER DELETE ON video FOR EACH ROW
BEGIN
    INSERT historico_video (vitrine_id, url, data_criacao, data_remocao)
    VALUES (OLD.vitrine_id, OLD.url, OLD.data_criacao, UNIX_TIMESTAMP());
END
