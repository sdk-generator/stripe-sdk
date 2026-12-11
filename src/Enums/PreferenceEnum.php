<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The account's display preference.
 *
 * Used by:
 * - payment_method_config_resource_display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Acss_debit.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Affirm.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Afterpay_clearpay.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Alipay.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Alma.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Amazon_pay.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Apple_pay.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Apple_pay_later.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Au_becs_debit.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Bacs_debit.Display_preference.Preference
 * - V1.PaymentMethodConfigurations.Post.Bancontact.Display_preference.Preference
 * - and 113 more
 */
enum PreferenceEnum: string
{
    case None = 'none';
    case Off = 'off';
    case On = 'on';
}
