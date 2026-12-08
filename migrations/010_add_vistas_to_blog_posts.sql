-- -----------------------------------------------------------
-- 010 · Contador de lecturas para "Lo más leído"
-- Añade `vistas` a blog_posts y un índice para ordenar el ranking.
-- Los artículos existentes arrancan en 0; el ranking se llena solo
-- con las lecturas reales a partir de esta migración.
-- -----------------------------------------------------------

ALTER TABLE `blog_posts`
    ADD COLUMN `vistas` BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER `interes`;

ALTER TABLE `blog_posts`
    ADD KEY `blog_posts_vistas_index` (`vistas`);
