<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Funding;

/**
 * Whether to fund this transaction with Naver Pay points or a card.
 *
 * Used by:
 * - payment_method_naver_pay.Funding
 * - V1.PaymentIntents.Post.Payment_method_data.Naver_pay.Funding
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_data.Naver_pay.Funding
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_data.Naver_pay.Funding
 * - V1.PaymentMethods.Post.Naver_pay.Funding
 * - V1.SetupIntents.Post.Payment_method_data.Naver_pay.Funding
 * - V1.SetupIntents.ByIntent.Post.Payment_method_data.Naver_pay.Funding
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_data.Naver_pay.Funding
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_data.Naver_pay.Funding
 */
enum NaverPayEnum: string
{
    case Card = 'card';
    case Points = 'points';
}
