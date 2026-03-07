DELIMITER $$

CREATE PROCEDURE sp_registrar_player (
    IN p_id_player INT,
    IN p_nm_nick VARCHAR(100),
    IN p_nm_email VARCHAR(100),
    IN p_senha_hash VARCHAR(255),
    IN p_cd_cpf CHAR(11),
    IN p_dt_nascimento DATE,
    IN p_qt_vbucks INT,
    IN p_qt_lvl MEDIUMINT,
    IN p_nm_plataforma VARCHAR(30),
    IN p_nm_pais VARCHAR(60),
    IN p_nm_player VARCHAR(100)
)
BEGIN
    -- Verifica email existente
    IF EXISTS (
        SELECT 1 FROM tb_player 
        WHERE nm_email COLLATE utf8mb4_unicode_ci = p_nm_email COLLATE utf8mb4_unicode_ci
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erro: Email já cadastrado.';
    END IF;

    -- Verifica nick existente
    IF EXISTS (
        SELECT 1 FROM tb_player 
        WHERE nm_nick COLLATE utf8mb4_unicode_ci = p_nm_nick COLLATE utf8mb4_unicode_ci
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erro: Nick já cadastrado.';
    END IF;

    -- Verifica CPF existente
    IF EXISTS (
        SELECT 1 FROM tb_player 
        WHERE cd_cpf COLLATE utf8mb4_unicode_ci = p_cd_cpf COLLATE utf8mb4_unicode_ci
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erro: CPF já cadastrado.';
    END IF;

    INSERT INTO tb_player (
        id_player, nm_nick, nm_email, senha_hash, cd_cpf, dt_nascimento,
        qt_vbucks, qt_lvl, nm_plataforma, nm_pais, nm_player
    )
    VALUES (
        p_id_player, p_nm_nick, p_nm_email, p_senha_hash, p_cd_cpf, p_dt_nascimento,
        p_qt_vbucks, p_qt_lvl, p_nm_plataforma, p_nm_pais, p_nm_player
    );
END$$


DELIMITER ;