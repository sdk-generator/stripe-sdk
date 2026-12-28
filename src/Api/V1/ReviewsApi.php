<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Review};
use \StripeSDK\DTOs\V1\Reviews\Get\Response200;
use \StripeSDK\Path\V1\Reviews\ByReview;
use \StripeSDK\Query\V1\Reviews\Get;
use \StripeSDK\Query\V1\Reviews\ByReview\Get as ByReviewGet;

final class ReviewsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reviews',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReview(
        ByReview $path,
        ?ByReviewGet $query = null,
        ?Connector $connector = null,
    ): Review|Error|null {
        /** @var Review|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reviews/{review}',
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
            responses: [200 => Review::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
