USE octum_supera;

DROP TRIGGER IF EXISTS tr_anunciante_au_historico_inserir;

CREATE TRIGGER tr_anunciante_au_historico_inserir AFTER UPDATE ON anunciante FOR EACH ROW
BEGIN
    INSERT historico_anunciante (id, tipo_anunciante_id, cidade_id, usuario, senha, endereco, bairro, numero, complemento, cep, ativo, data_criacao, data_alteracao)
    VALUES (OLD.id, OLD.tipo_anunciante_id, OLD.cidade_id, OLD.usuario, OLD.senha, OLD.endereco, OLD.bairro, OLD.numero, OLD.complemento, OLD.cep, OLD.ativo, OLD.data_criacao, UNIX_TIMESTAMP());
END
