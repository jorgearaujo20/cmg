-- =============================================================================
-- Módulo: MÍDIA APLICATIVO (DIRTRANS)
-- Imagens/vídeos exibidos em popup na tela principal do aplicativo do motorista
-- (carga_veiculo.php e API mobile/api/midia).
-- =============================================================================

CREATE TABLE IF NOT EXISTS `midia_app` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `titulo`      VARCHAR(150)     NOT NULL,
    `legenda`     VARCHAR(500)     NULL DEFAULT NULL,
    `tipo`        ENUM('imagem','video') NOT NULL,
    `arquivo`     VARCHAR(255)     NOT NULL COMMENT 'Nome do arquivo em app/dirtrans/midia_app/arquivos/',
    `mime`        VARCHAR(80)      NULL DEFAULT NULL,
    `tamanho`     INT UNSIGNED     NULL DEFAULT NULL COMMENT 'Tamanho em bytes',
    `ativo`       TINYINT(1)       NOT NULL DEFAULT 1,
    `ordem`       INT              NOT NULL DEFAULT 0,
    `data_inicio` DATE             NULL DEFAULT NULL COMMENT 'NULL = sem data inicial',
    `data_fim`    DATE             NULL DEFAULT NULL COMMENT 'NULL = sem data final',
    `id_usuario`  INT              NULL DEFAULT NULL COMMENT 'Usuário DIRTRANS que cadastrou',
    `created`     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated`     DATETIME         NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_midia_app_exibicao` (`ativo`, `data_inicio`, `data_fim`, `ordem`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
