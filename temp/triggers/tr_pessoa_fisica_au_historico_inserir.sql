USE octum_supera;

DROP TRIGGER IF EXISTS tr_pessoa_fisica_au_historico_inserir;

CREATE TRIGGER tr_pessoa_fisica_au_historico_inserir AFTER UPDATE ON pessoa_fisica FOR EACH ROW
BEGIN
    INSERT historico_pessoa_fisica (id, anunciante_id, nome, cpf, data_nascimento, nome_exibicao, data_criacao, data_alteracao)
    VALUES (OLD.id, OLD.anunciante_id, OLD.nome, OLD.cpf, OLD.data_nascimento, OLD.nome_exibicao, OLD.data_criacao, UNIX_TIMESTAMP());
END
