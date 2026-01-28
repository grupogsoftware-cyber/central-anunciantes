USE octum_supera;

DROP TRIGGER IF EXISTS tr_vitrine_au_historico_inserir;

CREATE TRIGGER tr_vitrine_au_historico_inserir AFTER UPDATE ON vitrine FOR EACH ROW
BEGIN
    INSERT historico_vitrine (id, codigo_id, anunciante_id, categoria_id, cidade_id, tipo_vitrine_id, logotipo, uri, endereco, bairro, numero, complemento, cep, publicado, ativo,
        adulto, revisado, data_publicacao, data_criacao, visualizar_endereco, descricao, data_alteracao)
    VALUES (OLD.id, OLD.codigo_id, OLD.anunciante_id, OLD.categoria_id, OLD.cidade_id, OLD.tipo_vitrine_id, OLD.logotipo, OLD.uri, OLD.endereco, OLD.bairro, OLD.numero,
        OLD.complemento, OLD.cep, OLD.publicado, OLD.ativo, OLD.adulto, OLD.revisado, OLD.data_publicacao, OLD.data_criacao, OLD.visualizar_endereco, OLD.descricao,
        UNIX_TIMESTAMP());
END
