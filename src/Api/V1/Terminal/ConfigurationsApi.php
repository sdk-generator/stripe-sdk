<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Configuration as DeletedTerminalConfiguration;
use \StripeSDK\DTOs\Terminal\Configuration;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post as ByConfigurationPost;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Get\Response200;
use \StripeSDK\Path\V1\Terminal\Configurations\ByConfiguration;
use \StripeSDK\Query\V1\Terminal\Configurations\Get;
use \StripeSDK\Query\V1\Terminal\Configurations\ByConfiguration\Get as ByConfigurationGet;

final class ConfigurationsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/terminal/configurations',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/configurations',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByConfiguration(
        ByConfiguration $path,
        ?Connector $connector = null,
    ): DeletedTerminalConfiguration|Error|null {
        /** @var DeletedTerminalConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/terminal/configurations/{configuration}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedTerminalConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ByConfiguration $path,
        ?ByConfigurationGet $query = null,
        ?Connector $connector = null,
    ): Configuration|DeletedTerminalConfiguration|Error|null {
        /** @var Configuration|DeletedTerminalConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/terminal/configurations/{configuration}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalConfiguration::class], whenMissing: Configuration::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ByConfiguration $path,
        ByConfigurationPost|null $body = null,
        ?Connector $connector = null,
    ): Configuration|DeletedTerminalConfiguration|Error|null {
        /** @var Configuration|DeletedTerminalConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/configurations/{configuration}',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalConfiguration::class], whenMissing: Configuration::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
