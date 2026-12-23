<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{CustomerSession, Error, PostCustomerSessionsBody};

final class V1CustomerSessionsApi extends StripeSDK
{
    public static function post(
        PostCustomerSessionsBody $body,
        ?Connector $connector = null,
    ): CustomerSession|Error|null {
        /** @var CustomerSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customer_sessions',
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
            responses: [200 => CustomerSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
