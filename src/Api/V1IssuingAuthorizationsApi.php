<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Authorization;
use \StripeSDK\DTOs\V1\Issuing\Authorizations\ByAuthorization\Post;
use \StripeSDK\DTOs\V1\Issuing\Authorizations\Get\Response200;
use \StripeSDK\Path\AuthorizationPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingAuthorizationsQuery};

final class V1IssuingAuthorizationsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingAuthorizationsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAuthorization(
        AuthorizationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Authorization|Error|null {
        /** @var Authorization|Error|null $result */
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
            responses: [200 => Authorization::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAuthorization(
        AuthorizationPath $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Authorization|Error|null {
        /** @var Authorization|Error|null $result */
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
            responses: [200 => Authorization::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
