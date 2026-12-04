SET @has_legacy = (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'farm_parish');
SET @sql = IF(@has_legacy > 0, 'UPDATE users SET parish = farm_parish WHERE role = ''farmer'' AND (parish IS NULL OR parish = '''') AND farm_parish IS NOT NULL', 'SELECT ''No legacy parish column'' AS result');
PREPARE reconcile_location FROM @sql;
EXECUTE reconcile_location;
DEALLOCATE PREPARE reconcile_location;
