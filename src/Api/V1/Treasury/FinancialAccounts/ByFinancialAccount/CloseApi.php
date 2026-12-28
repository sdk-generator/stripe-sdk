<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury\FinancialAccounts\ByFinancialAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\FinancialAccount;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close\Post;
use \StripeSDK\Path\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close;

final class CloseApi extends StripeSDK
{
    public static function postByFinancialAccount(
        Close $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): FinancialAccount|Error|null {
        /** @var FinancialAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/financial_accounts/{financial_account}/close',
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
            responses: [200 => FinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
