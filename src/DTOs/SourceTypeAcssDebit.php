<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeAcssDebit extends DTO
{
    public ?string $bank_address_city;

    public ?string $bank_address_line_1;

    public ?string $bank_address_line_2;

    public ?string $bank_address_postal_code;

    public ?string $bank_name;

    public ?string $category;

    public ?string $country;

    public ?string $fingerprint;

    public ?string $last4;

    public ?string $routing_number;
}
