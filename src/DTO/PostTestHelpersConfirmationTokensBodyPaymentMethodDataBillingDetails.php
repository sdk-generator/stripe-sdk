<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodDataBillingDetails extends DTO
{
    public string|PostTestHelpersConfirmationTokensBodyPaymentMethodDataBillingDetailsAddressOption1 $address;

    public string $email;

    public string $name;

    public string $phone;

    #[Length(max: 5000)]
    public string $tax_id;
}
