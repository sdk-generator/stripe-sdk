<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    ApplePayDomain, DeletedApplePayDomain, Error, GetApplePayDomainsResponse200, PostApplePayDomainsBody
};
use \StripeSDK\Path\DomainPath;
use \StripeSDK\Query\{ExpandQuery, GetApplePayDomainsQuery};

final class V1ApplePayDomainsApi extends StripeSDK
{
    public static function get(
        ?GetApplePayDomainsQuery $query = null,
        ?Connector $connector = null,
    ): GetApplePayDomainsResponse200|Error|null {
        /** @var GetApplePayDomainsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apple_pay/domains',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetApplePayDomainsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostApplePayDomainsBody $body,
        ?Connector $connector = null,
    ): ApplePayDomain|Error|null {
        /** @var ApplePayDomain|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apple_pay/domains',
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
            responses: [200 => ApplePayDomain::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByDomain(
        DomainPath $path,
        ?Connector $connector = null,
    ): DeletedApplePayDomain|Error|null {
        /** @var DeletedApplePayDomain|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/apple_pay/domains/{domain}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedApplePayDomain::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByDomain(
        DomainPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ApplePayDomain|Error|null {
        /** @var ApplePayDomain|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apple_pay/domains/{domain}',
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
            responses: [200 => ApplePayDomain::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
