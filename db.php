<?php
// Returns a submitted form field, or null if it is missing or not plain text.
function field($name)
{
    $value = $_POST[$name] ?? null;
    return is_string($value) ? $value : null;
}

// Each site has its own database user, created in sql/setup.sql.
// The vulnerable site's user can only read baddb, so an injection cannot go further.
function connect($database)
{
    $user = $database === 'baddb' ? 'demo_vulnerable' : 'demo_secure';
    return mysqli_connect(
        getenv('DB_HOST') ?: '127.0.0.1',
        $user,
        $user,
        $database,
        (int) (getenv('DB_PORT') ?: 3306)
    );
}
