<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodDetailsCryptoNetwork, PaymentMethodDetailsCryptoTokenCurrency};

final class PaymentMethodDetailsCrypto extends DTO
{
    #[Length(max: 5000)]
    public string $buyer_address;

    public PaymentMethodDetailsCryptoNetwork $network;

    public PaymentMethodDetailsCryptoTokenCurrency $token_currency;

    #[Length(max: 5000)]
    public string $transaction_hash;
}
