<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing\Meters\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\Meter;
use \StripeSDK\DTOs\V1\Billing\Meters\ById\Reactivate\Post;
use \StripeSDK\Path\V1\Billing\Meters\ById\Reactivate;

final class ReactivateApi extends StripeSDK
{
    public static function postById(
        Reactivate $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Meter|Error|null {
        /** @var Meter|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meters/{id}/reactivate',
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
            responses: [200 => Meter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
