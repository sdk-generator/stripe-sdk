<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedTaxId, Error, TaxId};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\TaxIds\Post;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\TaxIds\Get\Response200;
use \StripeSDK\Path\{CustomerIdPath7068c3bd, CustomerPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1CustomersTaxIdsApi extends StripeSDK
{
    public static function getByCustomer(
        CustomerPath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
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
        CustomerPath $path,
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
        CustomerIdPath7068c3bd $path,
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
        CustomerIdPath7068c3bd $path,
        ?ExpandQuery $query = null,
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
