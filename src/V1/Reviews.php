<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class Reviews extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/reviews [operationId: GetReviews] */
    /**
     * List all open reviews
     *
     * <p>Returns a list of <code>Review</code> objects that have <code>open</code> set to <code>true</code>. The objects are sorted in descending order by creation date, with the most recently created object appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Reviews\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Reviews\Get $query = null): \StripeSDK\Responses\V1\Reviews\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Reviews::class)->get($body, $query);
    }

    /** GET /v1/reviews/{review} [operationId: GetReviewsReview] */
    /**
     * Retrieve a review
     *
     * <p>Retrieves a <code>Review</code> object.</p>
     */
    public static function getByReview(string $review, \StripeSDK\Bodies\Form\V1\Reviews\ByReview\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Reviews\ByReview\Get $query = null): \StripeSDK\DTOs\Review|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Reviews::class)->getByReview($review, $body, $query);
    }
}
