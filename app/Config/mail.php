
<?php

// Load SMTP configuration from environment variables.
return [
    'host' => getenv('MAIL_HOST') ?: 'mailpit',
    'port' => (int)(getenv('MAIL_PORT') ?: 1025),

    'username' => getenv('MAIL_USERNAME') ?: '',
    'password' => getenv('MAIL_PASSWORD') ?: '',

    'auth' => filter_var(
        getenv('MAIL_AUTH') ?: 'false',
        FILTER_VALIDATE_BOOLEAN
    ),

    'encryption' => getenv('MAIL_ENCRYPTION') ?: 'none',

    'from_email' => getenv('MAIL_FROM') ?: 'notifications@agrireach.local',
    'from_name' => getenv('MAIL_FROM_NAME') ?: 'AgriReach',
];

