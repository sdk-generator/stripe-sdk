<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTaxSettingsBody, TaxSettings};
use \StripeSDK\Query\ExpandQuery;

final class V1TaxSettingsApi extends StripeSDK
{
    public static function get(
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TaxSettings|Error|null {
        /** @var TaxSettings|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/settings',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TaxSettings::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTaxSettingsBody|null $body = null,
        ?Connector $connector = null,
    ): TaxSettings|Error|null {
        /** @var TaxSettings|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/settings',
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
            responses: [200 => TaxSettings::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
