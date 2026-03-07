DELIMITER $$

CREATE TRIGGER trg_item_lancamento
BEFORE INSERT ON tb_vestiario
FOR EACH ROW
BEGIN
    IF NEW.dt_lancamento = CURDATE() THEN
        SET NEW.ic_status = 'Disponível';
    END IF;
END$$

DELIMITER ;