<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Charges\ByCharge\Dispute;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Dispute, Error};
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Close\Post;
use \StripeSDK\Path\V1\Charges\ByCharge\Dispute\Close;

final class CloseApi extends StripeSDK
{
    public static function postByCharge(
        Close $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Dispute|Error|null {
        /** @var Dispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges/{charge}/dispute/close',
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
            responses: [200 => Dispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
