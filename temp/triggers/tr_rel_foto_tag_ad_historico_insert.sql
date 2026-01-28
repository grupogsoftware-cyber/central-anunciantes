USE octum_supera;

DROP TRIGGER IF EXISTS tr_rel_foto_tag_ad_historico_insert;

CREATE TRIGGER tr_rel_foto_tag_ad_historico_insert AFTER DELETE ON rel_foto_tag FOR EACH ROW
BEGIN
    INSERT historico_rel_foto_tag (foto_id, tag_id, data_remocao)
    VALUES (OLD.foto_id, OLD.tag_id, UNIX_TIMESTAMP());
END
