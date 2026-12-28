<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing\CreditGrants\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\CreditGrant;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\ById\VoidModel\Post;
use \StripeSDK\Path\V1\Billing\CreditGrants\ById\VoidModel;

final class VoidModelApi extends StripeSDK
{
    public static function postById(
        VoidModel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): CreditGrant|Error|null {
        /** @var CreditGrant|Error|null $result */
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
            responses: [200 => CreditGrant::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
