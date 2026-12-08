<?php

declare(strict_types=1);

namespace StripeSDK\V1\Terminal;

final class Configurations extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/terminal/configurations [operationId: GetTerminalConfigurations] */
    /**
     * List all Configurations
     *
     * <p>Returns a list of <code>Configuration</code> objects.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Terminal\Configurations\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Terminal\Configurations\Get $query = null): \StripeSDK\Responses\V1\Terminal\Configurations\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Configurations::class)->get($body, $query);
    }

    /** POST /v1/terminal/configurations [operationId: PostTerminalConfigurations] */
    /**
     * Create a Configuration
     *
     * <p>Creates a new <code>Configuration</code> object.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Terminal\Configurations\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Terminal\Configuration|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Configurations::class)->post($body);
    }

    /** DELETE /v1/terminal/configurations/{configuration} [operationId: DeleteTerminalConfigurationsConfiguration] */
    /**
     * Delete a Configuration
     *
     * <p>Deletes a <code>Configuration</code> object.</p>
     */
    public static function deleteByConfiguration(string $configuration, \StripeSDK\Bodies\Form\V1\Terminal\Configurations\ByConfiguration\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\DeletedTerminal\Configuration|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Configurations::class)->deleteByConfiguration($configuration, $body);
    }

    /** GET /v1/terminal/configurations/{configuration} [operationId: GetTerminalConfigurationsConfiguration] */
    /**
     * Retrieve a Configuration
     *
     * <p>Retrieves a <code>Configuration</code> object.</p>
     */
    public static function getByConfiguration(string $configuration, \StripeSDK\Bodies\Form\V1\Terminal\Configurations\ByConfiguration\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Terminal\Configurations\ByConfiguration\Get $query = null): \StripeSDK\Responses\V1\Terminal\Configurations\ByConfiguration\GetStatus200\ByConfigurationGetStatus200Response|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Configurations::class)->getByConfiguration($configuration, $body, $query);
    }

    /** POST /v1/terminal/configurations/{configuration} [operationId: PostTerminalConfigurationsConfiguration] */
    /**
     * Update a Configuration
     *
     * <p>Updates a new <code>Configuration</code> object.</p>
     */
    public static function postByConfiguration(string $configuration, \StripeSDK\Bodies\Form\V1\Terminal\Configurations\ByConfiguration\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\Responses\V1\Terminal\Configurations\ByConfiguration\PostStatus200\ByConfigurationPostStatus200Response|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Configurations::class)->postByConfiguration($configuration, $body);
    }
}
