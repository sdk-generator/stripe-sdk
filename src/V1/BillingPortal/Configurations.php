<?php

declare(strict_types=1);

namespace StripeSDK\V1\BillingPortal;

final class Configurations extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/billing_portal/configurations [operationId: GetBillingPortalConfigurations] */
    /**
     * List portal configurations
     *
     * <p>Returns a list of configurations that describe the functionality of the customer portal.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\BillingPortal\Configurations\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\BillingPortal\Configurations\Get $query = null): \StripeSDK\Responses\V1\BillingPortal\Configurations\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\BillingPortal\Configurations::class)->get($body, $query);
    }

    /** POST /v1/billing_portal/configurations [operationId: PostBillingPortalConfigurations] */
    /**
     * Create a portal configuration
     *
     * <p>Creates a configuration that describes the functionality and behavior of a PortalSession</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\BillingPortal\Configurations\Post $body): \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\BillingPortal\Configurations::class)->post($body);
    }

    /** GET /v1/billing_portal/configurations/{configuration} [operationId: GetBillingPortalConfigurationsConfiguration] */
    /**
     * Retrieve a portal configuration
     *
     * <p>Retrieves a configuration that describes the functionality of the customer portal.</p>
     */
    public static function getByConfiguration(string $configuration, \StripeSDK\Bodies\Form\V1\BillingPortal\Configurations\ByConfiguration\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\BillingPortal\Configurations\ByConfiguration\Get $query = null): \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\BillingPortal\Configurations::class)->getByConfiguration($configuration, $body, $query);
    }

    /** POST /v1/billing_portal/configurations/{configuration} [operationId: PostBillingPortalConfigurationsConfiguration] */
    /**
     * Update a portal configuration
     *
     * <p>Updates a configuration that describes the functionality of the customer portal.</p>
     */
    public static function postByConfiguration(string $configuration, \StripeSDK\Bodies\Form\V1\BillingPortal\Configurations\ByConfiguration\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\BillingPortal\Configurations::class)->postByConfiguration($configuration, $body);
    }
}
