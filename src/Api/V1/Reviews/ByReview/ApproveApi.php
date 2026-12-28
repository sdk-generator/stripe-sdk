<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Reviews\ByReview;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Review};
use \StripeSDK\DTOs\V1\Reviews\ByReview\Approve\Post;
use \StripeSDK\Path\V1\Reviews\ByReview\Approve;

final class ApproveApi extends StripeSDK
{
    public static function postByReview(
        Approve $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Review|Error|null {
        /** @var Review|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/reviews/{review}/approve',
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
            responses: [200 => Review::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
