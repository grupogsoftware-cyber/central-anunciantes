USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS migracao;

CREATE PROCEDURE migracao
(
    p_step tinyint
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro, @line;*/
        
        SELECT @line;

        ROLLBACK;
    END;

    START TRANSACTION;

    SET @line = 0; -- DEBUG

	-- ----------------------------------------------------------------------------------------------------
	-- POPULAR TABELA ANUNCIANTE
	-- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT anunciante (id, tipo_anunciante_id, cidade_id, usuario, endereco, bairro, numero, complemento, cep, ativo, data_criacao)
		SELECT
			dcg.id
		   ,CASE WHEN dcg.cpf <> '' THEN 1 ELSE 2 END
		   ,c.id
		   ,TRIM(dcg.usuario)
		   ,CASE WHEN TRIM(dcg.endereco) = '' THEN NULL ELSE TRIM(dcg.endereco) END
		   ,CASE WHEN TRIM(dcg.bairro) = '' THEN NULL ELSE TRIM(dcg.bairro) END
		   ,CASE WHEN TRIM(dcg.numero) = '' THEN NULL ELSE TRIM(dcg.numero) END
		   ,CASE WHEN TRIM(dcg.complemento) = '' THEN NULL ELSE TRIM(dcg.complemento) END
		   ,CASE
				WHEN TRIM(dcg.cep) = '' THEN NULL
				WHEN LENGTH(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', '')) <> 8 THEN NULL
				ELSE CONCAT(SUBSTRING(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', ''), 1, 5), '-', SUBSTRING(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', ''), 6, 3))
			END
		   ,1
		   ,UNIX_TIMESTAMP(dcg.data_cad)
		FROM dg_cadastro_geral dcg
			LEFT JOIN estado e ON dcg.estado = e.uf
			LEFT JOIN cidade c ON dcg.cidade = c.cidade
				AND c.estado_id = e.id
		WHERE dcg.tipo_di = 7
		ORDER BY dcg.id ASC;
	END IF;

    SET @line = 1; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- PREENCHER CIDADE_ID DA TABELA ANUNCIANTE = NULL
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		UPDATE anunciante a
			INNER JOIN correio.tend_endereco te ON a.cep = te.cep
		SET a.cidade_id = te.id_cidade
		WHERE a.cidade_id IS NULL
			AND a.cep IS NOT NULL;
	END IF;

    SET @line = 2; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA PESSOA_FISICA
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		SET @@SESSION.sql_mode = 'ALLOW_INVALID_DATES';

		INSERT pessoa_fisica (anunciante_id, nome, cpf, data_nascimento, nome_exibicao, data_criacao)
		SELECT
			aux.anunciante_id
		   ,aux.nome
		   ,aux.cpf
		   ,CASE WHEN aux.data_nascimento BETWEEN -2147483648 AND 2147483647 THEN aux.data_nascimento ELSE NULL END
		   ,aux.nome_exibicao
		   ,aux.data_criacao
		FROM (  SELECT
					a.id anunciante_id
				   ,TRIM(dcg.nome) nome
				   ,CASE
						WHEN TRIM(dcg.cpf) = '' THEN NULL
						WHEN LENGTH(REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')) <> 11 THEN RIGHT(CONCAT('00000000000', REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')), 11)
						ELSE REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')
					END cpf
				   ,CASE
						WHEN dcg.data_nasc LIKE '%/%/%' AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y'))
						WHEN dcg.data_nasc LIKE '%/%/%' THEN UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y'))
						WHEN dcg.data_nasc LIKE '%-%-%' AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d'))
						WHEN dcg.data_nasc LIKE '%-%-%' THEN UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d'))
						WHEN (LENGTH(TRIM(dcg.data_nasc)) = 8 OR LENGTH(TRIM(dcg.data_nasc)) = 6) AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d%m%Y')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d%m%Y'))
						WHEN LENGTH(TRIM(dcg.data_nasc)) = 8 OR LENGTH(TRIM(dcg.data_nasc)) = 6 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d%m%Y'))
						ELSE NULL
					END data_nascimento
				   ,TRIM(dcg.usuario) nome_exibicao
				   ,UNIX_TIMESTAMP(dcg.data_cad) data_criacao
				FROM anunciante a
					INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
				WHERE a.tipo_anunciante_id = 1) aux
		ORDER BY aux.anunciante_id ASC;
	END IF;

    SET @line = 3; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA PESSOA_JURIDICA
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT pessoa_juridica (anunciante_id, razao_social, nome_fantasia, cnpj, data_criacao)
		SELECT
			a.id
		   ,TRIM(dcg.razao)
		   ,TRIM(dcg.fantasia)
		   ,CASE
				WHEN TRIM(dcg.cnpj) = '' THEN NULL
				WHEN LENGTH(TRIM(dcg.cnpj)) <> 14 THEN RIGHT(CONCAT('00000000000000', TRIM(dcg.cnpj)), 14)
				ELSE TRIM(dcg.cnpj)
			END
		   ,UNIX_TIMESTAMP(dcg.data_cad)
		FROM anunciante a
			INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
		WHERE a.tipo_anunciante_id = 2;
	END IF;

    SET @line = 4; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA DISTRIBUIDOR
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT distribuidor (id, nome, usuario, cpf, data_nascimento, cidade_id, endereco, bairro, numero, complemento, cep, ativo, data_ativacao, data_criacao)
		SELECT aux.id, aux.nome, aux.usuario, aux.cpf, CASE WHEN aux.data_nascimento BETWEEN -2147483648 AND 2147483647 THEN aux.data_nascimento ELSE NULL END,
			   aux.cidade_id, aux.endereco, aux.bairro, aux.numero, aux.complemento, aux.cep, aux.ativo, aux.data_ativacao, aux.data_criacao
		FROM (  SELECT
					dcg.id
				   ,CASE WHEN TRIM(dcg.nome) = '' THEN NULL ELSE TRIM(dcg.nome) END nome
				   ,CASE WHEN TRIM(dcg.usuario) = '' THEN NULL ELSE TRIM(dcg.usuario) END usuario
				   ,CASE
						WHEN TRIM(dcg.cpf) = '' THEN NULL
						WHEN LENGTH(REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')) <> 11 THEN RIGHT(CONCAT('00000000000', REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')), 11)
						ELSE REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')
					END cpf
				   ,CASE
						WHEN dcg.data_nasc LIKE '%/%/%' AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y'))
						WHEN dcg.data_nasc LIKE '%/%/%' THEN UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y'))
						WHEN dcg.data_nasc LIKE '%-%-%' AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d'))
						WHEN dcg.data_nasc LIKE '%-%-%' THEN UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d'))
						WHEN (LENGTH(TRIM(dcg.data_nasc)) = 8 OR LENGTH(TRIM(dcg.data_nasc)) = 6) AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d%m%Y')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d%m%Y'))
						WHEN LENGTH(TRIM(dcg.data_nasc)) = 8 OR LENGTH(TRIM(dcg.data_nasc)) = 6 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d%m%Y'))
						ELSE NULL
					END data_nascimento
				   ,c.id cidade_id
				   ,CASE WHEN TRIM(dcg.endereco) = '' THEN NULL ELSE TRIM(dcg.endereco) END endereco
				   ,CASE WHEN TRIM(dcg.bairro) = '' THEN NULL ELSE TRIM(dcg.bairro) END bairro
				   ,CASE WHEN TRIM(dcg.numero) = '' THEN NULL ELSE TRIM(dcg.numero) END numero
				   ,CASE WHEN TRIM(dcg.complemento) = '' THEN NULL ELSE TRIM(dcg.complemento) END complemento
				   ,CASE
						WHEN TRIM(dcg.cep) = '' THEN NULL
						WHEN LENGTH(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', '')) <> 8 THEN NULL
						ELSE CONCAT(SUBSTRING(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', ''), 1, 5), '-', SUBSTRING(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', ''), 6, 3))
					END cep
				   ,CASE WHEN dcg.data_ativ = 0 THEN 0 ELSE 1 END ativo
				   ,CASE WHEN dcg.data_ativ = 0 THEN NULL ELSE UNIX_TIMESTAMP(dcg.data_ativ) END data_ativacao
				   ,UNIX_TIMESTAMP(dcg.data_cad) data_criacao
				FROM dg_cadastro_geral dcg
					LEFT JOIN estado e ON dcg.estado = e.uf
					LEFT JOIN cidade c ON dcg.cidade = c.cidade
						AND c.estado_id = e.id
				WHERE dcg.tipo_di <> 7
					AND dcg.usuario <> 's218-s218') aux
		ORDER BY aux.id ASC;
	END IF;

    SET @line = 5; -- DEBUG

	IF p_step > @line THEN
		UPDATE distribuidor d1
            INNER JOIN dg_cadastro_geral dcg ON d1.id = dcg.id
            INNER JOIN distribuidor d2 ON dcg.upline = d2.id
        SET d1.patrocinador_id = CASE WHEN dcg.upline = 0 THEN NULL ELSE d2.id END;
	END IF;

    SET @line = 6; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- PREENCHER CIDADE_ID DA TABELA DISTRIBUIDOR = NULL
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		UPDATE distribuidor d
			INNER JOIN correio.tend_endereco te ON d.cep = te.cep
		SET d.cidade_id = te.id_cidade
		WHERE d.cidade_id IS NULL
			AND d.cep IS NOT NULL;
	END IF;

    SET @line = 7; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA CODIGO
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT codigo (id, distribuidor_id, codigo, data_criacao, data_reserva, data_ativacao)
		SELECT
			dcp.id
		   ,d.id
		   ,dcp.cod
		   ,UNIX_TIMESTAMP(DATE_SUB(dcp.venc, INTERVAL 1 YEAR))
           ,UNIX_TIMESTAMP(dcp.venc)
		   ,CASE WHEN dcp.utilizado = 'sim' THEN UNIX_TIMESTAMP(dcp.data_utilizacao) ELSE NULL END
		FROM dg_controle_pag dcp
            INNER JOIN distribuidor d ON dcp.id_distribuidor = d.id;
	END IF;

    SET @line = 8; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA VITRINE COM OS ANÚNCIOS COMPLETOS
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT vitrine (id, codigo_id, anunciante_id, categoria_id, cidade_id, tipo_vitrine_id, logotipo, uri, endereco, bairro, numero, complemento, cep, publicado, ativo,
			revisado, data_publicacao, data_criacao, descricao)
		SELECT
			da.id
		   ,cd.id
		   ,a.id
		   ,c.id
		   ,a.cidade_id
		   ,CASE WHEN da.tipo = 'G' THEN 2 ELSE 1 END
		   ,CASE WHEN TRIM(dcg.foto) = '' THEN NULL ELSE TRIM(dcg.foto) END
		   ,CASE WHEN TRIM(da.uri) = '' THEN NULL ELSE TRIM(da.uri) END
		   ,a.endereco
		   ,a.bairro
		   ,a.numero
		   ,a.complemento
		   ,a.cep
		   ,CASE WHEN da.concluido = 'sim' THEN 1 ELSE 0 END
		   ,CASE WHEN da.ativo = 'sim' THEN 1 ELSE 0 END
		   ,CASE WHEN da.revisado = 'sim' THEN 1 ELSE 0 END
		   ,CASE WHEN da.concluido = 'sim' THEN UNIX_TIMESTAMP(da.data_conc) ELSE NULL END
		   ,a.data_criacao
		   ,CASE WHEN TRIM(da.descricao) = '' THEN NULL ELSE TRIM(da.descricao) END
		FROM dg_anuncios da
			INNER JOIN  dg_controle_pag dcp ON da.id_cod = dcp.id
			INNER JOIN anunciante a ON da.id_anunciante = a.id
			INNER JOIN categoria c ON da.sessao LIKE CONCAT(c.uri, '%')
			INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            INNER JOIN codigo cd ON dcp.id = cd.id
		WHERE da.id_cod <> 0;
	END IF;

    SET @line = 9; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA VITRINE COM OS ANÚNCIOS GRÁTIS
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT vitrine (id, anunciante_id, categoria_id, cidade_id, tipo_vitrine_id, logotipo, uri, endereco, bairro, numero, complemento, cep, publicado, ativo, revisado,
			data_publicacao, data_criacao, descricao)
		SELECT
			da.id
		   ,a.id
		   ,c.id
		   ,a.cidade_id
		   ,CASE WHEN da.tipo = 'G' THEN 2 ELSE 1 END
		   ,CASE WHEN TRIM(dcg.foto) = '' THEN NULL ELSE TRIM(dcg.foto) END
		   ,CASE WHEN TRIM(da.uri) = '' THEN NULL ELSE TRIM(da.uri) END
		   ,a.endereco
		   ,a.bairro
		   ,a.numero
		   ,a.complemento
		   ,a.cep
		   ,CASE WHEN da.concluido = 'sim' THEN 1 ELSE 0 END
		   ,CASE WHEN da.ativo = 'sim' THEN 1 ELSE 0 END
		   ,CASE WHEN da.revisado = 'sim' THEN 1 ELSE 0 END
		   ,CASE WHEN da.concluido = 'sim' THEN UNIX_TIMESTAMP(da.data_conc) ELSE NULL END
		   ,a.data_criacao
		   ,CASE WHEN TRIM(da.descricao) = '' THEN NULL ELSE TRIM(da.descricao) END
		FROM dg_anuncios da
			INNER JOIN anunciante a ON da.id_anunciante = a.id
			INNER JOIN categoria c ON da.sessao = c.uri
			INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
		WHERE da.id_cod = 0;
	END IF;

    SET @line = 10; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA VIDEO
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT video (vitrine_id, url, data_criacao)
		SELECT v.id, TRIM(da.url1), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.url1 IS NOT NULL
			AND TRIM(da.url1) <> ''
		UNION ALL
		SELECT v.id, TRIM(da.url2), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.url2 IS NOT NULL
			AND TRIM(da.url2) <> ''
		UNION ALL
		SELECT v.id, TRIM(da.url3), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.url3 IS NOT NULL
		AND TRIM(da.url3) <> '';
	END IF;

    SET @line = 11; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA REL_VITRINE_FORMA_PAGAMENTO
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT rel_vitrine_forma_pagamento (vitrine_id, forma_pagamento_id)
		SELECT v.id, fp.id
		FROM dg_forma_pag_anunciante dfpa
			INNER JOIN anunciante a ON dfpa.id_anunciante = a.id
			INNER JOIN vitrine v ON a.id = v.anunciante_id
			INNER JOIN forma_pagamento fp ON dfpa.id_forma_pag = fp.id
		ORDER BY 1, 2;
	END IF;

    SET @line = 12; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA PARCEIRO
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT parceiro (vitrine_id, imagem, data_criacao)
		SELECT v.id, CONCAT('files/', v.id, '_1_parc.jpg'), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN anunciante a ON da.id_anunciante = a.id
			INNER JOIN vitrine v ON a.id = v.anunciante_id
		WHERE da.foto_parceiro1 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_2_parc.jpg'), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto_parceiro2 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_3_parc.jpg'), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto_parceiro3 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_4_parc.jpg'), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto_parceiro4 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_5_parc.jpg'), v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto_parceiro5 = 1;
	END IF;

    SET @line = 13; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR TABELA FOTO
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
		SELECT v.id, CONCAT('files/', v.id, '_p.jpg'), CASE WHEN TRIM(da.texto_fotop) = '' THEN NULL ELSE TRIM(da.texto_fotop) END, 0, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.fotop = 1
		UNION ALL
		SELECT
			v.id, CONCAT('files/', v.id, '_1.jpg'), CASE WHEN TRIM(da.texto_foto1) = '' THEN NULL ELSE TRIM(da.texto_foto1) END, 1, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto1 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_2.jpg'), CASE WHEN TRIM(da.texto_foto2) = '' THEN NULL ELSE TRIM(da.texto_foto2) END, 2, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto2 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_3.jpg'), CASE WHEN TRIM(da.texto_foto3) = '' THEN NULL ELSE TRIM(da.texto_foto3) END, 3, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto3 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_4.jpg'), CASE WHEN TRIM(da.texto_foto4) = '' THEN NULL ELSE TRIM(da.texto_foto4) END, 4, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto4 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_5.jpg'), CASE WHEN TRIM(da.texto_foto5) = '' THEN NULL ELSE TRIM(da.texto_foto5) END, 5, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto5 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_6.jpg'), CASE WHEN TRIM(da.texto_foto6) = '' THEN NULL ELSE TRIM(da.texto_foto6) END, 6, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto6 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_7.jpg'), CASE WHEN TRIM(da.texto_foto7) = '' THEN NULL ELSE TRIM(da.texto_foto7) END, 7, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto7 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_8.jpg'), CASE WHEN TRIM(da.texto_foto8) = '' THEN NULL ELSE TRIM(da.texto_foto8) END, 8, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto8 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_9.jpg'), CASE WHEN TRIM(da.texto_foto9) = '' THEN NULL ELSE TRIM(da.texto_foto9) END, 9, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto9 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_10.jpg'), CASE WHEN TRIM(da.texto_foto10) = '' THEN NULL ELSE TRIM(da.texto_foto10) END, 10, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto10 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_11.jpg'), CASE WHEN TRIM(da.texto_foto11) = '' THEN NULL ELSE TRIM(da.texto_foto11) END, 11, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto11 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_12.jpg'), CASE WHEN TRIM(da.texto_foto12) = '' THEN NULL ELSE TRIM(da.texto_foto12) END, 12, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto12 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_13.jpg'), CASE WHEN TRIM(da.texto_foto13) = '' THEN NULL ELSE TRIM(da.texto_foto13) END, 13, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto13 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_14.jpg'), CASE WHEN TRIM(da.texto_foto14) = '' THEN NULL ELSE TRIM(da.texto_foto14) END, 14, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto14 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_15.jpg'), CASE WHEN TRIM(da.texto_foto15) = '' THEN NULL ELSE TRIM(da.texto_foto15) END, 15, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto15 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_16.jpg'), CASE WHEN TRIM(da.texto_foto16) = '' THEN NULL ELSE TRIM(da.texto_foto16) END, 16, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto16 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_17.jpg'), CASE WHEN TRIM(da.texto_foto17) = '' THEN NULL ELSE TRIM(da.texto_foto17) END, 17, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto17 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_18.jpg'), CASE WHEN TRIM(da.texto_foto18) = '' THEN NULL ELSE TRIM(da.texto_foto18) END, 18, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto18 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_19.jpg'), CASE WHEN TRIM(da.texto_foto19) = '' THEN NULL ELSE TRIM(da.texto_foto19) END, 19, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto19 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_20.jpg'), CASE WHEN TRIM(da.texto_foto20) = '' THEN NULL ELSE TRIM(da.texto_foto20) END, 20, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto20 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_21.jpg'), CASE WHEN TRIM(da.texto_foto21) = '' THEN NULL ELSE TRIM(da.texto_foto21) END, 21, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto21 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_22.jpg'), CASE WHEN TRIM(da.texto_foto22) = '' THEN NULL ELSE TRIM(da.texto_foto22) END, 22, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto22 = 1
		UNION ALL
		SELECT v.id, CONCAT('files/', v.id, '_23.jpg'), CASE WHEN TRIM(da.texto_foto23) = '' THEN NULL ELSE TRIM(da.texto_foto23) END, 23, v.data_criacao
		FROM dg_anuncios da
			INNER JOIN vitrine v ON da.id = v.id
		WHERE da.foto23 = 1;
	END IF;

    SET @line = 14; -- DEBUG

    -- ----------------------------------------------------------------------------------------------------
    -- POPULAR CONTATOS
    -- ----------------------------------------------------------------------------------------------------
	IF p_step > @line THEN
		CALL contato_popular(2, 0, 'A_Telefone');
		SET @line = 15; -- DEBUG
		CALL contato_popular(15, 0, 'A_Celular');
		SET @line = 16; -- DEBUG
		CALL contato_popular(1, 0, 'A_Email');
		SET @line = 17; -- DEBUG
		CALL contato_popular(5, 0, 'A_Facebook');
		SET @line = 18; -- DEBUG
		CALL contato_popular(6, 0, 'A_Twitter');
		SET @line = 19; -- DEBUG
		CALL contato_popular(7, 0, 'A_Skype');
		SET @line = 20; -- DEBUG
		CALL contato_popular(9, 0, 'A_Site');
		SET @line = 21; -- DEBUG

		CALL contato_popular(1, 1, 'V_Email');
		SET @line = 22; -- DEBUG
		CALL contato_popular(2, 1, 'V_Telefone');
		SET @line = 23; -- DEBUG
		CALL contato_popular(2, 1, 'V_Telefone_Adicional');
		SET @line = 24; -- DEBUG
		CALL contato_popular(4, 1, 'V_Fax');
		SET @line = 25; -- DEBUG
		CALL contato_popular(5, 1, 'V_Facebook');
		SET @line = 26; -- DEBUG
		CALL contato_popular(6, 1, 'V_Twitter');
		SET @line = 27; -- DEBUG
		CALL contato_popular(7, 1, 'V_Skype');
		SET @line = 28; -- DEBUG
		CALL contato_popular(9, 1, 'V_Site');
		SET @line = 29; -- DEBUG
		CALL contato_popular(15, 1, 'V_Celular');
		SET @line = 30; -- DEBUG

		CALL contato_popular(1, 2, 'D_Email');
		SET @line = 31; -- DEBUG
		CALL contato_popular(2, 2, 'D_Telefone');
		SET @line = 32; -- DEBUG
		CALL contato_popular(15, 2, 'D_Celular');
		SET @line = 33; -- DEBUG
	END IF;

    SELECT 'THE END!!!';

    COMMIT;
END
