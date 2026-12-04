CREATE TABLE IF NOT EXISTS LogSistema (
    id_log BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id VARCHAR(32) NULL,
    nome_guerra VARCHAR(100) NULL,
    acao VARCHAR(40) NOT NULL,
    recurso VARCHAR(100) NOT NULL,
    registro_id VARCHAR(64) NULL,
    resultado VARCHAR(20) NOT NULL,
    codigo_http SMALLINT UNSIGNED NULL,
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_log),
    KEY idx_log_sistema_data (criado_em),
    KEY idx_log_sistema_usuario (usuario_id, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
