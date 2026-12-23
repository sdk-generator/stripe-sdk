<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    BillingCreditGrant, Error, GetBillingCreditGrantsResponse200, PostBillingCreditGrantsBody,
    PostBillingCreditGrantsIdBody
};
use \StripeSDK\Path\IdPath2ea17097;
use \StripeSDK\Query\{ExpandQuery, GetBillingCreditGrantsQuery};

final class V1BillingCreditGrantsApi extends StripeSDK
{
    public static function get(
        ?GetBillingCreditGrantsQuery $query = null,
        ?Connector $connector = null,
    ): GetBillingCreditGrantsResponse200|Error|null {
        /** @var GetBillingCreditGrantsResponse200|Error|null $result */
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
            responses: [200 => GetBillingCreditGrantsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostBillingCreditGrantsBody $body,
        ?Connector $connector = null,
    ): BillingCreditGrant|Error|null {
        /** @var BillingCreditGrant|Error|null $result */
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
            responses: [200 => BillingCreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath2ea17097 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BillingCreditGrant|Error|null {
        /** @var BillingCreditGrant|Error|null $result */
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
            responses: [200 => BillingCreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPath2ea17097 $path,
        PostBillingCreditGrantsIdBody|null $body = null,
        ?Connector $connector = null,
    ): BillingCreditGrant|Error|null {
        /** @var BillingCreditGrant|Error|null $result */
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
            responses: [200 => BillingCreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
