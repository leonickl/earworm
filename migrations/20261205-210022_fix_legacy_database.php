<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

/**
 * Rebuild legacy tables so they become strict and use proper types.
 * Covers string/varchar/datetime/boolean types.
 */
return new Migration(function (DB $db) {
    $tables = $db->select(
        "SELECT name, sql FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
    )->filter(function (object $table) {
        $sql = $table->sql ?? '';

        $strict = preg_match('/\bstrict\b/i', $sql) === 1;
        $legacy = preg_match('/\b(string|varchar\s*\(|datetime|boolean)\b/i', $sql) === 1;

        return ! $strict || $legacy;
    });

    if (count($tables) === 0) {
        return;
    }

    // capture indexes for affected tables to recreate them afterwards
    $tableNames = $tables->map(fn (object $t) => $t->name)->toArray();
    $placeholders = implode(', ', array_fill(0, count($tableNames), '?'));
    $indexes = $db->select(
        "SELECT name, tbl_name, sql FROM sqlite_master WHERE type = 'index' AND sql IS NOT NULL AND tbl_name IN ($placeholders) ORDER BY tbl_name, name",
        $tableNames,
    );

    $fk = $db->select('PRAGMA foreign_keys')->first();
    $fkRow = $fk ? (array) $fk : [];
    $fkOn = (int) ($fkRow['foreign_keys'] ?? 0) === 1;

    $db->sql('PRAGMA foreign_keys = OFF');

    try {
        $db->sql('begin');

        // drop views depending on the tables
        $db->sql('drop view if exists track_infos');
        $db->sql('drop view if exists history');

        foreach ($tables as $table) {
            $name = $table->name;
            $tmp = $name . '__strict_tmp';

            $createSql = $table->sql;

            // Replace the table name with the temporary name.
            $createSql = preg_replace(
                '/^(\s*CREATE\s+TABLE\s+)(["`]?)(?:' . preg_quote($name, '/') . ')\2/i',
                '$1"' . $tmp . '"',
                $createSql,
                1,
            );

            // Replace "string" column types with "text".
            $createSql = preg_replace('/\bstring\b/i', 'text', $createSql);

            // Normalize other non-strict types so the table can be STRICT.
            $createSql = preg_replace('/\bvarchar\s*\(\s*\d+\s*\)/i', 'text', $createSql);
            $createSql = preg_replace('/\bdatetime\b/i', 'text', $createSql);
            $createSql = preg_replace('/\bboolean\b/i', 'integer', $createSql);

            // "nullable" was used as a loose type marker; in SQLite columns are nullable by default.
            $createSql = preg_replace('/\bnullable\b/i', '', $createSql);

            // Make the new table STRICT (idempotent guard).
            if (! preg_match('/\bSTRICT\b\s*;?\s*$/i', $createSql)) {
                $createSql = preg_replace('/\)\s*;?\s*$/', ') strict', $createSql, 1);
            }

            $db->sql('drop table if exists "' . $tmp . '"');
            $db->sql($createSql);

            $oldCols = $db->columnNames($name)->toArray();
            $newInfos = $db->select('PRAGMA table_info("' . $tmp . '")');

            $selectExprs = [];
            foreach ($newInfos as $info) {
                $info = (array) $info;
                $col = $info['name'];

                // Only copy columns that exist in the old table.
                if (! in_array($col, $oldCols, true)) {
                    continue;
                }

                $quoted = '"' . str_replace('"', '""', $col) . '"';
                $type = strtoupper(trim((string) ($info['type'] ?? '')));
                $notNull = (int) ($info['notnull'] ?? 0) === 1;
                $dflt = $info['dflt_value'] ?? null;

                $baseType = strtoupper(trim(preg_split('/\s+/', $type)[0] ?? ''));

                if (in_array($baseType, ['INT', 'INTEGER'], true)) {
                    // Coerce dirty values (e.g. empty strings) so STRICT integer columns accept them.
                    $fallback = $notNull ? ($dflt !== null ? $dflt : '0') : 'NULL';
                    $selectExprs[] = "CASE"
                        . " WHEN \"$col\" IS NULL THEN " . ($notNull ? $fallback : 'NULL')
                        . " WHEN typeof(\"$col\") = 'integer' OR typeof(\"$col\") = 'real' THEN \"$col\""
                        . " WHEN trim(CAST(\"$col\" AS TEXT)) = '' THEN $fallback"
                        . " ELSE CAST(\"$col\" AS INTEGER)"
                        . " END AS $quoted";
                } elseif ($baseType === 'REAL') {
                    $fallback = $notNull ? ($dflt !== null ? $dflt : '0') : 'NULL';
                    $selectExprs[] = "CASE"
                        . " WHEN \"$col\" IS NULL THEN " . ($notNull ? $fallback : 'NULL')
                        . " WHEN typeof(\"$col\") = 'real' OR typeof(\"$col\") = 'integer' THEN \"$col\""
                        . " WHEN trim(CAST(\"$col\" AS TEXT)) = '' THEN $fallback"
                        . " ELSE CAST(\"$col\" AS REAL)"
                        . " END AS $quoted";
                } else {
                    // TEXT / BLOB / ANY: preserve as-is.
                    $selectExprs[] = $quoted;
                }
            }

            // Build column list in target table order, but only common columns.
            $commonCols = [];
            foreach ($newInfos as $info) {
                $info = (array) $info;
                if (in_array($info['name'], $oldCols, true)) {
                    $commonCols[] = '"' . str_replace('"', '""', $info['name']) . '"';
                }
            }

            $columnsSql = implode(', ', $commonCols);
            $selectSql = implode(', ', $selectExprs);

            $db->sql("insert into \"$tmp\" ($columnsSql) select $selectSql from \"$name\"");
            $db->sql("drop table \"$name\"");
            $db->sql("alter table \"$tmp\" rename to \"$name\"");
        }

        // recreate indexes
        foreach ($indexes as $index) {
            $db->sql($index->sql);
        }

        // recreate views
        $db->sql(file_get_contents(path('migrations/sql/history.sql')));
        $db->sql(file_get_contents(path('migrations/sql/track_infos.sql')));

        $db->sql('commit');
    } catch (Throwable $e) {
        $db->sql('rollback');
        throw $e;
    } finally {
        $db->sql('PRAGMA foreign_keys = ' . ($fkOn ? 'ON' : 'OFF'));
    }
});
