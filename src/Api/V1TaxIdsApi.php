<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{DeletedTaxId, Error, GetTaxIdsResponse200, PostTaxIdsBody, TaxId};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTaxIdsQuery};

final class V1TaxIdsApi extends StripeSDK
{
    public static function get(
        ?GetTaxIdsQuery $query = null,
        ?Connector $connector = null,
    ): GetTaxIdsResponse200|Error|null {
        /** @var GetTaxIdsResponse200|Error|null $result */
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
            responses: [200 => GetTaxIdsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTaxIdsBody $body,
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
        IdPathb7a765a9 $path,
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
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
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
