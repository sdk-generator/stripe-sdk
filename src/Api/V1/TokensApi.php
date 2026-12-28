<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Token};
use \StripeSDK\DTOs\V1\Tokens\Post;
use \StripeSDK\Path\V1\Tokens\ByToken;
use \StripeSDK\Query\V1\Tokens\ByToken\Get;

final class TokensApi extends StripeSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): Token|Error|null {
        /** @var Token|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tokens',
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

    public static function getByToken(
        ByToken $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Token|Error|null {
        /** @var Token|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tokens/{token}',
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
}
