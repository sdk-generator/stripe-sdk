<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Card;
use \StripeSDK\DTOs\V1\Issuing\Cards\Post;
use \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post as Post2;
use \StripeSDK\DTOs\V1\Issuing\Cards\Get\Response200;
use \StripeSDK\Path\CardPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingCardsQuery};

final class V1IssuingCardsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingCardsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/cards',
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
        Post $body,
        ?Connector $connector = null,
    ): Card|Error|null {
        /** @var Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/cards',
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
            responses: [200 => Card::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCard(
        CardPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Card|Error|null {
        /** @var Card|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/cards/{card}',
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
            responses: [200 => Card::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCard(
        CardPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Card|Error|null {
        /** @var Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/cards/{card}',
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
            responses: [200 => Card::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
