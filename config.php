<?php
function parseDatabaseUrl(string $databaseUrl): array {
    $parts = parse_url($databaseUrl);
    if (!$parts || empty($parts['scheme']) || empty($parts['host']) || empty($parts['path'])) {
        return [];
    }

    $scheme = strtolower($parts['scheme']);
    $dsn = '';
    if (in_array($scheme, ['pgsql', 'postgres'], true)) {
        $dbname = ltrim($parts['path'], '/');
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $parts['host'],
            $parts['port'] ?? 5432,
            $dbname
        );
    } elseif ($scheme === 'mysql') {
        $dbname = ltrim($parts['path'], '/');
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $parts['host'],
            $parts['port'] ?? 3306,
            $dbname
        );
    }

    return [
        'dsn' => $dsn,
        'user' => $parts['user'] ?? null,
        'pass' => $parts['pass'] ?? null,
    ];
}

function buildPgsqlDsnFromEnv(): ?array {
    $host = getenv('PGHOST') ?: getenv('DB_HOST');
    $dbname = getenv('PGDATABASE') ?: getenv('DB_NAME');
    if (!$host || !$dbname) {
        return null;
    }

    return [
        'dsn' => sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, getenv('PGPORT') ?: 5432, $dbname),
        'user' => getenv('PGUSER') ?: getenv('DB_USER') ?: null,
        'pass' => getenv('PGPASSWORD') ?: getenv('DB_PASS') ?: null,
    ];
}

$databaseUrl = getenv('DATABASE_URL') ?: getenv('PG_CONNECTION_STRING');
$pdo = null;

if ($databaseUrl) {
    $cfg = parseDatabaseUrl($databaseUrl);
} else {
    $cfg = buildPgsqlDsnFromEnv();
}

try {
    if (!empty($cfg) && !empty($cfg['dsn'])) {
        $pdo = new PDO($cfg['dsn'], $cfg['user'], $cfg['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('CREATE TABLE IF NOT EXISTS resenas (
            id SERIAL PRIMARY KEY,
            nombre_equipo TEXT NOT NULL,
            marca TEXT NOT NULL,
            precio NUMERIC NOT NULL CHECK (precio > 0),
            puntuacion INTEGER NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
            comentario TEXT,
            fecha_publicacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )');
    } else {
        $dbPath = __DIR__ . '/data/resenas.db';
        if (!is_dir(__DIR__ . '/data')) {
            mkdir(__DIR__ . '/data', 0777, true);
        }
        $pdo = new PDO('sqlite:' . $dbPath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS resenas (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre_equipo TEXT NOT NULL,
                marca TEXT NOT NULL,
                precio REAL NOT NULL CHECK (precio > 0),
                puntuacion INTEGER NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
                comentario TEXT,
                fecha_publicacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );
    }
} catch (PDOException $e) {
    die('Error de base de datos: ' . htmlspecialchars($e->getMessage()));
}

function getBackupPath() {
    return __DIR__ . '/data/resenas_backup.json';
}
?>