<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeMultibanco extends DTO
{
    public ?string $entity;

    public ?string $reference;

    public ?string $refund_account_holder_address_city;

    public ?string $refund_account_holder_address_country;

    public ?string $refund_account_holder_address_line1;

    public ?string $refund_account_holder_address_line2;

    public ?string $refund_account_holder_address_postal_code;

    public ?string $refund_account_holder_address_state;

    public ?string $refund_account_holder_name;

    public ?string $refund_iban;
}
