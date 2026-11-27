<?php
$required = ["DB_SERVER", "DB_USERNAME", "DB_PASSWORD", "DB_NAME"];
$config = [];
foreach ($required as $key) {
    $value = getenv($key);
    if ($value === false || $value === "") {
        http_response_code(503);
        echo "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>Service Unavailable</title></head>"
            . "<body style=\"font-family:sans-serif;text-align:center;padding:60px\">"
            . "<h2>Database configuration is unavailable.</h2>"
            . "<p>Please try again later.</p>"
            . "</body></html>";
        exit;
    }
    $config[$key] = $value;
}

define("DB_SERVER", $config["DB_SERVER"]);
define("DB_USERNAME", $config["DB_USERNAME"]);
define("DB_PASSWORD", $config["DB_PASSWORD"]);
define("DB_NAME", $config["DB_NAME"]);

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn === false) {
    http_response_code(503);
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Service Unavailable</title></head>'
        . '<body style="font-family:sans-serif;text-align:center;padding:60px">'
        . '<h2>&#9888; Database connection failed.</h2>'
        . '<p>Please try again later.</p>'
        . '</body></html>';
    exit;
}

// Ensure the site_settings table exists (used for site-wide config such as the event banner)
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS site_settings (
    setting_key  VARCHAR(100) NOT NULL PRIMARY KEY,
    setting_value TEXT,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");