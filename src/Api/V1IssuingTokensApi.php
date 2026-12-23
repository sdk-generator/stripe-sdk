<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetIssuingTokensResponse200, IssuingToken, PostIssuingTokensTokenBody};
use \StripeSDK\Path\TokenPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingTokensQuery};

final class V1IssuingTokensApi extends StripeSDK
{
    public static function get(
        GetIssuingTokensQuery $query,
        ?Connector $connector = null,
    ): GetIssuingTokensResponse200|Error|null {
        /** @var GetIssuingTokensResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/tokens',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetIssuingTokensResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByToken(
        TokenPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingToken|Error|null {
        /** @var IssuingToken|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/tokens/{token}',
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
            responses: [200 => IssuingToken::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByToken(
        TokenPath $path,
        PostIssuingTokensTokenBody $body,
        ?Connector $connector = null,
    ): IssuingToken|Error|null {
        /** @var IssuingToken|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/tokens/{token}',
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
            responses: [200 => IssuingToken::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
