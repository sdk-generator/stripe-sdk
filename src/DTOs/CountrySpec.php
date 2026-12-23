<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{CountrySpecSupportedBankAccountCurrencies, Strings};

final class CountrySpec extends DTO
{
    #[Required, Length(max: 5000)]
    public string $default_currency;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'country_spec';

    #[Required]
    public CountrySpecSupportedBankAccountCurrencies $supported_bank_account_currencies;

    #[Required]
    public Strings $supported_payment_currencies;

    #[Required]
    public Strings $supported_payment_methods;

    #[Required]
    public Strings $supported_transfer_countries;

    #[Required]
    public CountrySpecVerificationFields $verification_fields;
}
