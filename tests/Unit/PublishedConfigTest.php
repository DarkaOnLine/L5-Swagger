<?php

namespace Tests\Unit;

use L5Swagger\Generator;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;
use Symfony\Component\Process\Process;

#[TestDox('Published configuration')]
#[CoversNothing]
class PublishedConfigTest extends PHPUnitTestCase
{
    public function testPublishedConfigurationLoadsWithoutThePackage(): void
    {
        $script = <<<'PHP'
            function env(string $name, mixed $default = null): mixed
            {
                $value = getenv($name);
                return $value === false ? $default : $value;
            }

            function base_path(string $path): string
            {
                return $path;
            }

            function storage_path(string $path): string
            {
                return $path;
            }

            function loadVersion(string $path): string
            {
                $config = require $path;
                return $config['defaults']['scanOptions']['open_api_spec_version'];
            }

            putenv('L5_SWAGGER_OPEN_API_SPEC_VERSION');
            echo loadVersion($argv[1]), "\n";
            putenv('L5_SWAGGER_OPEN_API_SPEC_VERSION=3.1.0');
            echo loadVersion($argv[1]), "\n";
            PHP;

        // A fresh PHP process has no Composer autoloader for the development package.
        $process = new Process([PHP_BINARY, '-n', '-r', $script, dirname(__DIR__, 2).'/config/l5-swagger.php']);
        $process->mustRun();

        $this->assertSame(Generator::OPEN_API_DEFAULT_SPEC_VERSION."\n3.1.0\n", $process->getOutput());
    }
}
