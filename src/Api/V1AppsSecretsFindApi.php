<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{AppsSecret, Error};
use \StripeSDK\Query\GetAppsSecretsFindQuery;

final class V1AppsSecretsFindApi extends StripeSDK
{
    public static function get(
        GetAppsSecretsFindQuery $query,
        ?Connector $connector = null,
    ): AppsSecret|Error|null {
        /** @var AppsSecret|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apps/secrets/find',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => AppsSecret::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
