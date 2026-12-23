<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Capability, Error};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Capabilities\ByCapability\Post;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Capabilities\Get\Response200;
use \StripeSDK\Path\{AccountCapabilityPath, AccountPath};
use \StripeSDK\Query\ExpandQuery;

final class V1AccountsCapabilitiesApi extends StripeSDK
{
    public static function getByAccount(
        AccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/capabilities',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAccountAndCapability(
        AccountCapabilityPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Capability|Error|null {
        /** @var Capability|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/capabilities/{capability}',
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
            responses: [200 => Capability::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccountAndCapability(
        AccountCapabilityPath $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Capability|Error|null {
        /** @var Capability|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/capabilities/{capability}',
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
            responses: [200 => Capability::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
