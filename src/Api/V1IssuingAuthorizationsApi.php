<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetIssuingAuthorizationsResponse200, IssuingAuthorization, PostIssuingAuthorizationsAuthorizationBody
};
use \StripeSDK\Path\AuthorizationPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingAuthorizationsQuery};

final class V1IssuingAuthorizationsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingAuthorizationsQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingAuthorizationsResponse200|Error|null {
        /** @var GetIssuingAuthorizationsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/authorizations',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetIssuingAuthorizationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAuthorization(
        AuthorizationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingAuthorization|Error|null {
        /** @var IssuingAuthorization|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/authorizations/{authorization}',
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
            responses: [200 => IssuingAuthorization::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAuthorization(
        AuthorizationPath $path,
        PostIssuingAuthorizationsAuthorizationBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingAuthorization|Error|null {
        /** @var IssuingAuthorization|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/authorizations/{authorization}',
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
            responses: [200 => IssuingAuthorization::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
