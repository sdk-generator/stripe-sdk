<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SourceMandateNotification};
use \StripeSDK\Path\MandateNotificationSourcePath;
use \StripeSDK\Query\ExpandQuery;

final class V1SourcesMandateNotificationsApi extends StripeSDK
{
    public static function getBySourceAndMandateNotification(
        MandateNotificationSourcePath $path,
        ?ExpandQuery $query = null,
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
