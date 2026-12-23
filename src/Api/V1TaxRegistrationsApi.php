<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Registration;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post;
use \StripeSDK\DTOs\V1\Tax\Registrations\ById\Post as Post2;
use \StripeSDK\DTOs\V1\Tax\Registrations\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTaxRegistrationsQuery};

final class V1TaxRegistrationsApi extends StripeSDK
{
    public static function get(
        ?GetTaxRegistrationsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Registration|Error|null {
        /** @var Registration|Error|null $result */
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
            responses: [200 => Registration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Registration|Error|null {
        /** @var Registration|Error|null $result */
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
            responses: [200 => Registration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Registration|Error|null {
        /** @var Registration|Error|null $result */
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
            responses: [200 => Registration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
