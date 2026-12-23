<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetTaxRegistrationsResponse200, PostTaxRegistrationsBody, PostTaxRegistrationsIdBody, TaxRegistration
};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTaxRegistrationsQuery};

final class V1TaxRegistrationsApi extends StripeSDK
{
    public static function get(
        ?GetTaxRegistrationsQuery $query = null,
        ?Connector $connector = null,
    ): GetTaxRegistrationsResponse200|Error|null {
        /** @var GetTaxRegistrationsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/registrations',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTaxRegistrationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTaxRegistrationsBody $body,
        ?Connector $connector = null,
    ): TaxRegistration|Error|null {
        /** @var TaxRegistration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/registrations',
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
            responses: [200 => TaxRegistration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TaxRegistration|Error|null {
        /** @var TaxRegistration|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/registrations/{id}',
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
            responses: [200 => TaxRegistration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        PostTaxRegistrationsIdBody|null $body = null,
        ?Connector $connector = null,
    ): TaxRegistration|Error|null {
        /** @var TaxRegistration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/registrations/{id}',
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
            responses: [200 => TaxRegistration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
