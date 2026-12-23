<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetReviewsResponse200, Review};
use \StripeSDK\Path\ReviewPath;
use \StripeSDK\Query\{ExpandQuery, GetReviewsQuery};

final class V1ReviewsApi extends StripeSDK
{
    public static function get(
        ?GetReviewsQuery $query = null,
        ?Connector $connector = null,
    ): GetReviewsResponse200|Error|null {
        /** @var GetReviewsResponse200|Error|null $result */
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
            responses: [200 => GetReviewsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReview(
        ReviewPath $path,
        ?ExpandQuery $query = null,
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
