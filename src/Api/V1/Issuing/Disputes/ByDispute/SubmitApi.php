<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Issuing\Disputes\ByDispute;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Dispute;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Submit\Post;
use \StripeSDK\Path\V1\Issuing\Disputes\ByDispute\Submit;

final class SubmitApi extends StripeSDK
{
    public static function postByDispute(
        Submit $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Dispute|Error|null {
        /** @var Dispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/disputes/{dispute}/submit',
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
