<?php
/**
 * Simple .env Loader for Kural Technologies
 */

class EnvLoader {
    public static function load($path) {
        if (!file_exists($path)) {
            return false;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);

            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
        return true;
    }
}

// Load .env file
EnvLoader::load(__DIR__ . '/.env');

/**
 * Database Connection Factory for MS SQL Server
 */
function getDbConnection() {
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $db   = $_ENV['DB_NAME'] ?? 'master';
    $user = $_ENV['DB_USER'] ?? null;
    $pass = $_ENV['DB_PASS'] ?? null;
    $integrated = ($_ENV['DB_INTEGRATED_SECURITY'] ?? 'false') === 'true';
    
    if (empty($db)) return null;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    // Try SQLSRV driver first, then fallback to ODBC
    $drivers = PDO::getAvailableDrivers();
    
    try {
        if (in_array('sqlsrv', $drivers)) {
            $dsn = "sqlsrv:Server=$host;Database=$db;Encrypt=0;TrustServerCertificate=1";
            if ($integrated) $dsn .= ";IntegratedSecurity=true";
            return new PDO($dsn, $user, $pass, $options);
        } else if (in_array('odbc', $drivers)) {
            // Try modern ODBC drivers first
            $driverNames = ["ODBC Driver 18 for SQL Server", "ODBC Driver 17 for SQL Server", "SQL Server"];
            foreach ($driverNames as $driver) {
                $connectionString = "Driver={{$driver}};Server=$host;Database=$db;";
                if ($integrated) $connectionString .= "Trusted_Connection=yes;";
                if (strpos($driver, '18') !== false) $connectionString .= "TrustServerCertificate=yes;";
                
                try {
                    return new PDO("odbc:$connectionString", $user, $pass, $options);
                } catch (PDOException $e) {
                    $lastError = $e->getMessage();
                    continue; // Try next driver
                }
            }
            error_log("All ODBC drivers failed. Last error: " . $lastError);
            return null;
        } else {
            error_log("No compatible PDO drivers found (sqlsrv or odbc). Available: " . implode(', ', $drivers));
            return null;
        }
    } catch (\PDOException $e) {
        error_log("Database Connection Error: " . $e->getMessage());
        return null;
    }
}
?>
