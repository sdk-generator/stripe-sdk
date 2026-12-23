<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, LoginLink, PostAccountsAccountLoginLinksBody};
use \StripeSDK\Path\AccountPath;

final class V1AccountsLoginLinksApi extends StripeSDK
{
    public static function postByAccount(
        AccountPath $path,
        PostAccountsAccountLoginLinksBody|null $body = null,
        ?Connector $connector = null,
    ): LoginLink|Error|null {
        /** @var LoginLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/login_links',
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
            responses: [200 => LoginLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
