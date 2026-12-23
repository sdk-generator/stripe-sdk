<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedTerminalConfiguration, Error, GetTerminalConfigurationsResponse200, PostTerminalConfigurationsBody,
    PostTerminalConfigurationsConfigurationBody, TerminalConfiguration
};
use \StripeSDK\Path\ConfigurationPath;
use \StripeSDK\Query\{ExpandQuery, GetTerminalConfigurationsQuery};

final class V1TerminalConfigurationsApi extends StripeSDK
{
    public static function get(
        ?GetTerminalConfigurationsQuery $query = null,
        ?Connector $connector = null,
    ): GetTerminalConfigurationsResponse200|Error|null {
        /** @var GetTerminalConfigurationsResponse200|Error|null $result */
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
            responses: [200 => GetTerminalConfigurationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTerminalConfigurationsBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalConfiguration|Error|null {
        /** @var TerminalConfiguration|Error|null $result */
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
            responses: [200 => TerminalConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByConfiguration(
        ConfigurationPath $path,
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
        ConfigurationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TerminalConfiguration|DeletedTerminalConfiguration|Error|null {
        /** @var TerminalConfiguration|DeletedTerminalConfiguration|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalConfiguration::class], whenMissing: TerminalConfiguration::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ConfigurationPath $path,
        PostTerminalConfigurationsConfigurationBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalConfiguration|DeletedTerminalConfiguration|Error|null {
        /** @var TerminalConfiguration|DeletedTerminalConfiguration|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalConfiguration::class], whenMissing: TerminalConfiguration::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
