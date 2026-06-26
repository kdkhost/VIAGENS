-- Artefatos MariaDB 11+ complementares para Role Carioca Viagens ERP.
-- Execute apos as migrations Laravel em ambientes MariaDB/MySQL.

CREATE OR REPLACE VIEW vw_receita_por_mes AS
SELECT
    DATE_FORMAT(created_at, '%Y-%m') AS competencia,
    method AS metodo,
    status,
    SUM(amount) AS total
FROM payment_transactions
GROUP BY DATE_FORMAT(created_at, '%Y-%m'), method, status;

CREATE OR REPLACE VIEW vw_funil_orcamentos AS
SELECT
    status,
    COUNT(*) AS total,
    SUM(COALESCE(budget, 0)) AS valor_estimado
FROM quote_requests
GROUP BY status;

DELIMITER //

CREATE OR REPLACE PROCEDURE sp_resumo_dashboard()
BEGIN
    SELECT
        (SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL) AS clientes,
        (SELECT COUNT(*) FROM quote_requests WHERE status IN ('novo', 'em_atendimento')) AS leads_abertos,
        (SELECT COUNT(*) FROM reservations WHERE deleted_at IS NULL) AS reservas,
        (SELECT COALESCE(SUM(amount), 0) FROM payment_transactions WHERE status IN ('approved', 'paid', 'recebido')) AS receita_confirmada;
END//

CREATE OR REPLACE TRIGGER trg_payment_transactions_after_update
AFTER UPDATE ON payment_transactions
FOR EACH ROW
BEGIN
    IF NEW.reservation_id IS NOT NULL AND NEW.status IN ('approved', 'paid', 'recebido') AND OLD.status <> NEW.status THEN
        UPDATE reservations
           SET paid_amount = (
               SELECT COALESCE(SUM(amount), 0)
                 FROM payment_transactions
                WHERE reservation_id = NEW.reservation_id
                  AND status IN ('approved', 'paid', 'recebido')
           )
         WHERE id = NEW.reservation_id;
    END IF;
END//

DELIMITER ;
