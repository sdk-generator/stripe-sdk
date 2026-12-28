<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal\Readers\ByReader;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectPaymentMethod\Post;
use \StripeSDK\Path\V1\Terminal\Readers\ByReader\CollectPaymentMethod;

final class CollectPaymentMethodApi extends StripeSDK
{
    public static function postByReader(
        CollectPaymentMethod $path,
        Post $body,
        ?Connector $connector = null,
    ): Reader|Error|null {
        /** @var Reader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/readers/{reader}/collect_payment_method',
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
            responses: [200 => Reader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
