<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Review};
use \StripeSDK\DTOs\V1\Reviews\ByReview\Approve\Post;
use \StripeSDK\Path\ReviewPath;

final class V1ReviewsApproveApi extends StripeSDK
{
    public static function postByReview(
        ReviewPath $path,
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
