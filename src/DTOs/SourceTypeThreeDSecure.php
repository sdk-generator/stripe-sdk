<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeThreeDSecure extends DTO
{
    public ?string $address_line1_check;

    public ?string $address_zip_check;

    public ?bool $authenticated;

    public ?string $brand;

    public ?string $card;

    public ?string $country;

    public ?string $customer;

    public ?string $cvc_check;

    public ?string $dynamic_last4;

    public ?int $exp_month;

    public ?int $exp_year;

    public string $fingerprint;

    public ?string $funding;

    public ?string $last4;

    public ?string $name;

    public string $three_d_secure;

    public ?string $tokenization_method;
}
