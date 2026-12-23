<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Configuration as Configuration2;
use \StripeSDK\DTOs\Terminal\Configuration;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post as Post2;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Get\Response200;
use \StripeSDK\Path\ConfigurationPath;
use \StripeSDK\Query\{ExpandQuery, GetTerminalConfigurationsQuery};

final class V1TerminalConfigurationsApi extends StripeSDK
{
    public static function get(
        ?GetTerminalConfigurationsQuery $query = null,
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
        ConfigurationPath $path,
        ?Connector $connector = null,
    ): Configuration2|Error|null {
        /** @var Configuration2|Error|null $result */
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
            responses: [200 => Configuration2::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ConfigurationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Configuration|Configuration2|Error|null {
        /** @var Configuration|Configuration2|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => Configuration2::class], whenMissing: Configuration::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ConfigurationPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Configuration|Configuration2|Error|null {
        /** @var Configuration|Configuration2|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => Configuration2::class], whenMissing: Configuration::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
