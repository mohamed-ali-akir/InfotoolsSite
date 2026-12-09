-- =====================================================================
-- Requêtes d'analyse du journal d'audit (table audit_logs)
-- Table commune aux quatre applications (schéma du CRM).
-- Champs : user_id, table_name, row_id, action (INSERT/UPDATE/DELETE),
--          changed (JSON avant/après), ip, created_at (horodatage)
-- Les rendez-vous sont dans deux tables : appointments (RDV du CRM)
-- et appointment_requests (demandes déposées sur le site vitrine).
-- Le jeu d'essai (php artisan migrate:fresh --seed) produit un résultat
-- pour chacune des deux requêtes. Résultats obtenus : docs/exports/
-- =====================================================================

-- ---------------------------------------------------------------------
-- Version MySQL / MariaDB (serveur commun, quand il sera installé)
-- ---------------------------------------------------------------------

-- Requête 1 : rendez-vous modifiés plus de 2 fois dans la même semaine
SELECT a.table_name,
       a.row_id,
       YEARWEEK(a.created_at, 1)   AS semaine,
       COUNT(*)                    AS nb_modifications
FROM audit_logs a
WHERE a.table_name IN ('appointments', 'appointment_requests') AND a.action = 'UPDATE'
GROUP BY a.table_name, a.row_id, YEARWEEK(a.created_at, 1)
HAVING COUNT(*) > 2
ORDER BY nb_modifications DESC;

-- Requête 2 : suppressions par utilisateur
SELECT u.id, u.name, u.role, COUNT(*) AS nb_suppressions
FROM audit_logs a
JOIN users u ON u.id = a.user_id
WHERE a.action = 'DELETE'
GROUP BY u.id, u.name, u.role
ORDER BY nb_suppressions DESC, u.name;

-- Export complet du journal (pour le dossier)
SELECT id, user_id, table_name, row_id, action, changed, ip, created_at
FROM audit_logs
ORDER BY id;

-- ---------------------------------------------------------------------
-- Version SQLite (base actuelle, fichier partagé avec le CRM)
-- YEARWEEK n'existe pas en SQLite : on utilise strftime('%Y-%W').
-- ---------------------------------------------------------------------

-- Requête 1 (SQLite)
SELECT a.table_name,
       a.row_id,
       strftime('%Y-%W', a.created_at)  AS semaine,
       COUNT(*)                         AS nb_modifications
FROM audit_logs a
WHERE a.table_name IN ('appointments', 'appointment_requests') AND a.action = 'UPDATE'
GROUP BY a.table_name, a.row_id, strftime('%Y-%W', a.created_at)
HAVING COUNT(*) > 2
ORDER BY nb_modifications DESC;

-- Requête 2 (SQLite) : identique à la version MySQL
SELECT u.id, u.name, u.role, COUNT(*) AS nb_suppressions
FROM audit_logs a
JOIN users u ON u.id = a.user_id
WHERE a.action = 'DELETE'
GROUP BY u.id, u.name, u.role
ORDER BY nb_suppressions DESC, u.name;
