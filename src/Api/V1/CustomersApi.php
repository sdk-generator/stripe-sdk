<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Customer, DeletedCustomer, Error};
use \StripeSDK\DTOs\V1\Customers\Post;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post as ByCustomerPost;
use \StripeSDK\DTOs\V1\Customers\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer;
use \StripeSDK\Query\V1\Customers\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\Get as ByCustomerGet;

final class CustomersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers',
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
    ): Customer|Error|null {
        /** @var Customer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers',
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
            responses: [200 => Customer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByCustomer(
        ByCustomer $path,
        ?Connector $connector = null,
    ): DeletedCustomer|Error|null {
        /** @var DeletedCustomer|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/customers/{customer}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedCustomer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomer(
        ByCustomer $path,
        ?ByCustomerGet $query = null,
        ?Connector $connector = null,
    ): Customer|DeletedCustomer|Error|null {
        /** @var Customer|DeletedCustomer|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}',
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        ByCustomer $path,
        ByCustomerPost|null $body = null,
        ?Connector $connector = null,
    ): Customer|Error|null {
        /** @var Customer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}',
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
            responses: [200 => Customer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
