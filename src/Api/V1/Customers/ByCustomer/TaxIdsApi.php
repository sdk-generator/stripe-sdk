<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedTaxId, Error, TaxId};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\TaxIds\Post;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\TaxIds\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer\TaxIds;
use \StripeSDK\Path\V1\Customers\ByCustomer\TaxIds\ById;
use \StripeSDK\Query\V1\Customers\ByCustomer\TaxIds\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\TaxIds\ById\Get as ByIdGet;

final class TaxIdsApi extends StripeSDK
{
    public static function getByCustomer(
        TaxIds $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/tax_ids',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        TaxIds $path,
        Post $body,
        ?Connector $connector = null,
    ): TaxId|Error|null {
        /** @var TaxId|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/tax_ids',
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
            responses: [200 => TaxId::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByCustomerAndId(
        ById $path,
        ?Connector $connector = null,
    ): DeletedTaxId|Error|null {
        /** @var DeletedTaxId|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/customers/{customer}/tax_ids/{id}',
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

    public static function getByCustomerAndId(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): TaxId|Error|null {
        /** @var TaxId|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/tax_ids/{id}',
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
