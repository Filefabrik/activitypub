<?php

$standaloneDir = dirname(__DIR__).'/vendor/autoload.php';


if (file_exists($standaloneDir)) {
    require $standaloneDir;
    require  dirname(__DIR__).'/vendor/filefabrik/rfc9421/src/register-openssl-signing-verify.php';
} else {
    // testing in app-packages in laravel
    $inParent = dirname(__DIR__, 3).'/vendor/autoload.php';
    if (file_exists($inParent)) {
        require $inParent;
        /**
         * with filefabrik/rfc9421 signer
         */
        require dirname(__DIR__, 3).'/vendor/filefabrik/rfc9421/src/register-openssl-signing-verify.php';
    }
    //
    require_once dirname(__DIR__).'/tests/ActivityPhp/MyCustomOntology.php';
    require_once dirname(__DIR__).'/tests/ActivityPhp/MyCustomType.php';
    require_once dirname(__DIR__).'/tests/ActivityPhp/MyCustomValidator.php';
}

if (!str_starts_with(php_uname(), 'Windows')) {
    $webservers = [
        'local'   => [
            'host' => 'localhost',
            'port' => 8000,
        ],
        'distant' => [
            'host' => 'localhost',
            'port' => 8001,
        ],
    ];

    // Starts web servers
    foreach ($webservers as $name => $config) {
        extract($config);

        // Starts webserver
        $command = sprintf(
            'php -S %s:%d %s >/dev/null 2>&1 & echo $!',
            $host,
            $port,
            __DIR__."/WebServer/{$name}/router.php",
        );

        // Execute the command and store the process ID
        $output = [];
        exec($command, $output);
        $pid = (int)$output[0];

        echo sprintf(
                '%s - %s web server started on %s:%d with PID %d',
                date('r'),
                $name,
                $host,
                $port,
                $pid,
            ).PHP_EOL;

        $webservers[$name]['pid'] = $pid;
    }

    // Kill web servers when the process ends
    register_shutdown_function(function () use ($webservers) {
        foreach ($webservers as $name => $config) {
            extract($config);
            echo sprintf(
                    '%s - Killing %s web server process with ID %d',
                    date('r'),
                    $name,
                    $pid,
                ).PHP_EOL;
            exec('kill '.$pid);
        }
    });
}
