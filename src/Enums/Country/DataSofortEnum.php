<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Country;

/**
 * Used by:
 * - V1.PaymentIntents.Post.Payment_method_data.Sofort.Country
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_data.Sofort.Country
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_data.Sofort.Country
 * - V1.PaymentMethods.Post.Sofort.Country
 * - V1.SetupIntents.Post.Payment_method_data.Sofort.Country
 * - V1.SetupIntents.ByIntent.Post.Payment_method_data.Sofort.Country
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_data.Sofort.Country
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_data.Sofort.Country
 */
enum DataSofortEnum: string
{
    case AT = 'AT';
    case BE = 'BE';
    case DE = 'DE';
    case ES = 'ES';
    case IT = 'IT';
    case NL = 'NL';
}
