<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\CreditGrant;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\Post;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\ById\Post as Post2;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\Get\Response200;
use \StripeSDK\Path\IdPath2ea17097;
use \StripeSDK\Query\{ExpandQuery, GetBillingCreditGrantsQuery};

final class V1BillingCreditGrantsApi extends StripeSDK
{
    public static function get(
        ?GetBillingCreditGrantsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/credit_grants',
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
    ): CreditGrant|Error|null {
        /** @var CreditGrant|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/credit_grants',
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
            responses: [200 => CreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath2ea17097 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): CreditGrant|Error|null {
        /** @var CreditGrant|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/credit_grants/{id}',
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
            responses: [200 => CreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPath2ea17097 $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): CreditGrant|Error|null {
        /** @var CreditGrant|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/credit_grants/{id}',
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
            responses: [200 => CreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
