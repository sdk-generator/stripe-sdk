<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingCreditGrant, Error, PostBillingCreditGrantsIdVoidBody};
use \StripeSDK\Path\IdPath2ea17097;

final class V1BillingCreditGrantsVoidApi extends StripeSDK
{
    public static function postById(
        IdPath2ea17097 $path,
        PostBillingCreditGrantsIdVoidBody|null $body = null,
        ?Connector $connector = null,
    ): BillingCreditGrant|Error|null {
        /** @var BillingCreditGrant|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/credit_grants/{id}/void',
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
