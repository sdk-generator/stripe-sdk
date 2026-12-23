<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetQuotesResponse200, PostQuotesBody, PostQuotesQuoteBody, Quote};
use \StripeSDK\Path\QuotePath;
use \StripeSDK\Query\{ExpandQuery, GetQuotesQuery};

final class V1QuotesApi extends StripeSDK
{
    public static function get(
        ?GetQuotesQuery $query = null,
        ?Connector $connector = null,
    ): GetQuotesResponse200|Error|null {
        /** @var GetQuotesResponse200|Error|null $result */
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
            responses: [200 => GetQuotesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostQuotesBody|null $body = null,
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
        QuotePath $path,
        ?ExpandQuery $query = null,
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
        QuotePath $path,
        PostQuotesQuoteBody|null $body = null,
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
