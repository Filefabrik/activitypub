<?php declare(strict_types=1);

namespace ActivityPhpTest\Helpers;

final class EnsureTest
{
    private static bool $hasStarted = false;

    public static function bootIfNotBooted(bool $silent = false): void
    {
        if (self::$hasStarted) {
            return;
        }
        self::$hasStarted = true;
        $standaloneDir    = dirname(__DIR__, 2).'/vendor/autoload.php';

        if (file_exists($standaloneDir)) {
            $dirFix = 2;

            require $standaloneDir;
            require dirname(__DIR__, $dirFix).'/vendor/filefabrik/rfc9421/src/register-openssl-signing-verify.php';
        } else {
            $dirFix = 3;
            // testing in app-packages in Laravel
            $inParent = dirname(__DIR__, $dirFix).'/vendor/autoload.php';
            if (file_exists($inParent)) {
                require $inParent;
                /**
                 * with filefabrik/rfc9421 signer
                 */
                require dirname(__DIR__, $dirFix).'/vendor/filefabrik/rfc9421/src/register-openssl-signing-verify.php';
            }
        }
        //
        require_once dirname(__DIR__).'/ActivityPhp/MyCustomOntology.php';
        require_once dirname(__DIR__).'/ActivityPhp/MyCustomType.php';
        require_once dirname(__DIR__).'/ActivityPhp/MyCustomValidator.php';
        require_once dirname(__DIR__).'/ActivityPhp/MyIndependentType.php';
        self::startServers($silent);
    }

    private static function startServers(bool $silent = false): void
    {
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
                    dirname(__DIR__)."/WebServer/{$name}/router.php",
                );

                // Execute the command and store the process ID
                $output = [];
                exec($command, $output);
                $pid = (int)$output[0];
                if (!$silent) {
                    echo sprintf(
                            '%s - %s web server started on %s:%d with PID %d',
                            date('r'),
                            $name,
                            $host,
                            $port,
                            $pid,
                        ).PHP_EOL;
                }
                $webservers[$name]['pid'] = $pid;
            }

            // Kill web servers when the process ends
            register_shutdown_function(function () use ($webservers, $silent) {
                foreach ($webservers as $name => $config) {
                    extract($config);
                    if (!$silent) {
                        echo sprintf(
                                '%s - Killing %s web server process with ID %d',
                                date('r'),
                                $name,
                                $pid,
                            ).PHP_EOL;
                    }
                    exec('kill '.$pid);
                }
            });
        }
    }
}
