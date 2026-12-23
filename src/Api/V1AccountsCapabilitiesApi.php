<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Capability, Error, GetAccountsAccountCapabilitiesResponse200, PostAccountsAccountCapabilitiesCapabilityBody
};
use \StripeSDK\Path\{AccountCapabilityPath, AccountPath};
use \StripeSDK\Query\ExpandQuery;

final class V1AccountsCapabilitiesApi extends StripeSDK
{
    public static function getByAccount(
        AccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): GetAccountsAccountCapabilitiesResponse200|Error|null {
        /** @var GetAccountsAccountCapabilitiesResponse200|Error|null $result */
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
            responses: [200 => GetAccountsAccountCapabilitiesResponse200::class, 'default' => Error::class],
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
        PostAccountsAccountCapabilitiesCapabilityBody|null $body = null,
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
