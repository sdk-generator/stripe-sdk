<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingDispute, PostIssuingDisputesDisputeSubmitBody};
use \StripeSDK\Path\DisputePath;

final class V1IssuingDisputesSubmitApi extends StripeSDK
{
    public static function postByDispute(
        DisputePath $path,
        PostIssuingDisputesDisputeSubmitBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingDispute|Error|null {
        /** @var IssuingDispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/disputes/{dispute}/submit',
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
            responses: [200 => IssuingDispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
