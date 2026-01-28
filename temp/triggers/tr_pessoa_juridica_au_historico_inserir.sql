USE octum_supera;

DROP TRIGGER IF EXISTS tr_pessoa_juridica_au_historico_inserir;

CREATE TRIGGER tr_pessoa_juridica_au_historico_inserir AFTER UPDATE ON pessoa_juridica FOR EACH ROW
BEGIN
    INSERT historico_pessoa_juridica (id, anunciante_id, razao_social, nome_fantasia, cnpj, data_criacao, data_alteracao)
    VALUES (OLD.id, OLD.anunciante_id, OLD.razao_social, OLD.nome_fantasia, OLD.cnpj, OLD.data_criacao, UNIX_TIMESTAMP());
END
