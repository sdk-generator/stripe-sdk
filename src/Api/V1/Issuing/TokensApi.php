<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Issuing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Token;
use \StripeSDK\DTOs\V1\Issuing\Tokens\ByToken\Post;
use \StripeSDK\DTOs\V1\Issuing\Tokens\Get\Response200;
use \StripeSDK\Path\V1\Issuing\Tokens\ByToken;
use \StripeSDK\Query\V1\Issuing\Tokens\Get;
use \StripeSDK\Query\V1\Issuing\Tokens\ByToken\Get as ByTokenGet;

final class TokensApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByToken(
        ByToken $path,
        ?ByTokenGet $query = null,
        ?Connector $connector = null,
    ): Token|Error|null {
        /** @var Token|Error|null $result */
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
            responses: [200 => Token::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByToken(
        ByToken $path,
        Post $body,
        ?Connector $connector = null,
    ): Token|Error|null {
        /** @var Token|Error|null $result */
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
            responses: [200 => Token::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
