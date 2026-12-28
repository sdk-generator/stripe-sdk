<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedTaxId, Error, TaxId};
use \StripeSDK\DTOs\V1\TaxIds\Post;
use \StripeSDK\DTOs\V1\TaxIds\Get\Response200;
use \StripeSDK\Path\V1\TaxIds\ById;
use \StripeSDK\Query\V1\TaxIds\Get;
use \StripeSDK\Query\V1\TaxIds\ById\Get as ByIdGet;

final class TaxIdsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax_ids',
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
    ): TaxId|Error|null {
        /** @var TaxId|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax_ids',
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
            responses: [200 => TaxId::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteById(
        ById $path,
        ?Connector $connector = null,
    ): DeletedTaxId|Error|null {
        /** @var DeletedTaxId|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/tax_ids/{id}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedTaxId::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): TaxId|Error|null {
        /** @var TaxId|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax_ids/{id}',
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
            responses: [200 => TaxId::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
