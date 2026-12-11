<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Files;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'file',
        'purpose',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A file to upload. Make sure that the specifications follow RFC 2388, which defines file transfers for the `multipart/form-data` protocol.
     * Format: binary
     */
    public string|\Psr\Http\Message\UploadedFileInterface $file;
    /**
     * Optional parameters that automatically create a [file link](https://docs.stripe.com/api#file_links) for the newly created file.
     */
    public \StripeSDK\DTOs\V1\Files\Post\LinkDataDTO $file_link_data;
    /**
     * The [purpose](https://docs.stripe.com/file-upload#uploading-a-file) of the uploaded file.
     */
    public \StripeSDK\Enums\Purpose\V1FilesEnum $purpose;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->expand = $list : parent::assignMember($name, $value),
            'purpose' => is_string($value) ? $this->purpose = \StripeSDK\Enums\Purpose\V1FilesEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
