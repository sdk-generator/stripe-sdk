<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Sigma\SigmaApiQuery;
use \StripeSDK\DTOs\V1\Sigma\SavedQueries\ById\Post;
use \StripeSDK\Path\IdPath4ea8d28a;

final class V1SigmaSavedQueriesApi extends StripeSDK
{
    public static function postById(
        IdPath4ea8d28a $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): SigmaApiQuery|Error|null {
        /** @var SigmaApiQuery|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/sigma/saved_queries/{id}',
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
            responses: [200 => SigmaApiQuery::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
