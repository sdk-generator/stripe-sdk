<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\CreditNotes\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CreditNote, Error};
use \StripeSDK\DTOs\V1\CreditNotes\ById\VoidModel\Post;
use \StripeSDK\Path\V1\CreditNotes\ById\VoidModel;

final class VoidModelApi extends StripeSDK
{
    public static function postById(
        VoidModel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): CreditNote|Error|null {
        /** @var CreditNote|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/credit_notes/{id}/void',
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
            responses: [200 => CreditNote::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
