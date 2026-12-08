<?php

declare(strict_types=1);

namespace StripeSDK\V1\Issuing;

final class PhysicalBundles extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/issuing/physical_bundles [operationId: GetIssuingPhysicalBundles] */
    /**
     * List all physical bundles
     *
     * <p>Returns a list of physical bundle objects. The objects are sorted in descending order by creation date, with the most recently created object appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Issuing\PhysicalBundles\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Issuing\PhysicalBundles\Get $query = null): \StripeSDK\Responses\V1\Issuing\PhysicalBundles\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\PhysicalBundles::class)->get($body, $query);
    }

    /** GET /v1/issuing/physical_bundles/{physical_bundle} [operationId: GetIssuingPhysicalBundlesPhysicalBundle] */
    /**
     * Retrieve a physical bundle
     *
     * <p>Retrieves a physical bundle object.</p>
     */
    public static function getByPhysicalBundle(string $physical_bundle, \StripeSDK\Bodies\Form\V1\Issuing\PhysicalBundles\ByPhysicalBundle\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Issuing\PhysicalBundles\ByPhysicalBundle\Get $query = null): \StripeSDK\DTOs\Issuing\PhysicalBundle|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\PhysicalBundles::class)->getByPhysicalBundle($physical_bundle, $body, $query);
    }
}
