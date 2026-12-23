<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetIssuingCardsResponse200, IssuingCard, PostIssuingCardsBody, PostIssuingCardsCardBody};
use \StripeSDK\Path\CardPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingCardsQuery};

final class V1IssuingCardsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingCardsQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingCardsResponse200|Error|null {
        /** @var GetIssuingCardsResponse200|Error|null $result */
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
            responses: [200 => GetIssuingCardsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostIssuingCardsBody $body,
        ?Connector $connector = null,
    ): IssuingCard|Error|null {
        /** @var IssuingCard|Error|null $result */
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
            responses: [200 => IssuingCard::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCard(
        CardPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingCard|Error|null {
        /** @var IssuingCard|Error|null $result */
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
            responses: [200 => IssuingCard::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCard(
        CardPath $path,
        PostIssuingCardsCardBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingCard|Error|null {
        /** @var IssuingCard|Error|null $result */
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
            responses: [200 => IssuingCard::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
