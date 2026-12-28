<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethodConfiguration};
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post as ByConfigurationPost;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Get\Response200;
use \StripeSDK\Path\V1\PaymentMethodConfigurations\ByConfiguration;
use \StripeSDK\Query\V1\PaymentMethodConfigurations\Get;
use \StripeSDK\Query\V1\PaymentMethodConfigurations\ByConfiguration\Get as ByConfigurationGet;

final class PaymentMethodConfigurationsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_method_configurations',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethodConfiguration|Error|null {
        /** @var PaymentMethodConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_configurations',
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
            responses: [200 => PaymentMethodConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByConfiguration(
        ByConfiguration $path,
        ?ByConfigurationGet $query = null,
        ?Connector $connector = null,
    ): PaymentMethodConfiguration|Error|null {
        /** @var PaymentMethodConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_method_configurations/{configuration}',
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
            responses: [200 => PaymentMethodConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByConfiguration(
        ByConfiguration $path,
        ByConfigurationPost|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethodConfiguration|Error|null {
        /** @var PaymentMethodConfiguration|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_configurations/{configuration}',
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
            responses: [200 => PaymentMethodConfiguration::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
