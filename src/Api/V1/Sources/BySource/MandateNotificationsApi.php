<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Sources\BySource;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SourceMandateNotification};
use \StripeSDK\Path\V1\Sources\BySource\MandateNotifications\ByMandateNotification;
use \StripeSDK\Query\V1\Sources\BySource\MandateNotifications\ByMandateNotification\Get;

final class MandateNotificationsApi extends StripeSDK
{
    public static function getBySourceAndMandateNotification(
        ByMandateNotification $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): SourceMandateNotification|Error|null {
        /** @var SourceMandateNotification|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/sources/{source}/mandate_notifications/{mandate_notification}',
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
            responses: [200 => SourceMandateNotification::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
