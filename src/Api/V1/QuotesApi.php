<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Quote};
use \StripeSDK\DTOs\V1\Quotes\Post;
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post as ByQuotePost;
use \StripeSDK\DTOs\V1\Quotes\Get\Response200;
use \StripeSDK\Path\V1\Quotes\ByQuote;
use \StripeSDK\Query\V1\Quotes\Get;
use \StripeSDK\Query\V1\Quotes\ByQuote\Get as ByQuoteGet;

final class QuotesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/quotes',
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
    ): Quote|Error|null {
        /** @var Quote|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/quotes',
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
            responses: [200 => Quote::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByQuote(
        ByQuote $path,
        ?ByQuoteGet $query = null,
        ?Connector $connector = null,
    ): Quote|Error|null {
        /** @var Quote|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/quotes/{quote}',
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
            responses: [200 => Quote::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByQuote(
        ByQuote $path,
        ByQuotePost|null $body = null,
        ?Connector $connector = null,
    ): Quote|Error|null {
        /** @var Quote|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/quotes/{quote}',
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
            responses: [200 => Quote::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
