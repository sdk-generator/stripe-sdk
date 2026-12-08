<?php

declare(strict_types=1);

namespace StripeSDK\V1\Terminal;

final class Readers extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/terminal/readers [operationId: GetTerminalReaders] */
    /**
     * List all Readers
     *
     * <p>Returns a list of <code>Reader</code> objects.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Terminal\Readers\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Terminal\Readers\Get $query = null): \StripeSDK\Responses\V1\Terminal\Readers\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Readers::class)->get($body, $query);
    }

    /** POST /v1/terminal/readers [operationId: PostTerminalReaders] */
    /**
     * Create a Reader
     *
     * <p>Creates a new <code>Reader</code> object.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Terminal\Readers\Post $body): \StripeSDK\DTOs\Terminal\Reader|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Readers::class)->post($body);
    }

    /** DELETE /v1/terminal/readers/{reader} [operationId: DeleteTerminalReadersReader] */
    /**
     * Delete a Reader
     *
     * <p>Deletes a <code>Reader</code> object.</p>
     */
    public static function deleteByReader(string $reader, \StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\DeletedTerminal\Reader|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Readers::class)->deleteByReader($reader, $body);
    }

    /** GET /v1/terminal/readers/{reader} [operationId: GetTerminalReadersReader] */
    /**
     * Retrieve a Reader
     *
     * <p>Retrieves a <code>Reader</code> object.</p>
     */
    public static function getByReader(string $reader, \StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Terminal\Readers\ByReader\Get $query = null): \StripeSDK\Responses\V1\Terminal\Readers\ByReader\GetStatus200\ByReaderGetStatus200Response|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Readers::class)->getByReader($reader, $body, $query);
    }

    /** POST /v1/terminal/readers/{reader} [operationId: PostTerminalReadersReader] */
    /**
     * Update a Reader
     *
     * <p>Updates a <code>Reader</code> object by setting the values of the parameters passed. Any parameters not provided will be left unchanged.</p>
     */
    public static function postByReader(string $reader, \StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\Responses\V1\Terminal\Readers\ByReader\PostStatus200\ByReaderPostStatus200Response|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Terminal\Readers::class)->postByReader($reader, $body);
    }
}
