<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\BillingPortal;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\BillingPortal\Configuration;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post as ByConfigurationPost;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Get\Response200;
use \StripeSDK\Path\V1\BillingPortal\Configurations\ByConfiguration;
use \StripeSDK\Query\V1\BillingPortal\Configurations\Get;
use \StripeSDK\Query\V1\BillingPortal\Configurations\ByConfiguration\Get as ByConfigurationGet;

final class ConfigurationsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing_portal/configurations',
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

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing_portal/configurations',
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
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ByConfiguration $path,
        ?ByConfigurationGet $query = null,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing_portal/configurations/{configuration}',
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
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ByConfiguration $path,
        ByConfigurationPost|null $body = null,
        ?Connector $connector = null,
    ): Configuration|Error|null {
        /** @var Configuration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing_portal/configurations/{configuration}',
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
            responses: [200 => Configuration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
