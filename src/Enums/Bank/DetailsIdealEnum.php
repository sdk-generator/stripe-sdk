<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Bank;

/**
 * The customer's bank. Can be one of `abn_amro`, `adyen`, `asn_bank`, `bunq`, `buut`, `finom`, `handelsbanken`, `ing`, `knab`, `mollie`, `moneyou`, `n26`, `nn`, `rabobank`, `regiobank`, `revolut`, `sns_bank`, `triodos_bank`, `van_lanschot`, or `yoursafe`.
 *
 * Used by:
 * - payment_method_details_ideal.Bank
 * - payment_method_details_payment_record_ideal.Bank
 * - payment_method_ideal.Bank
 * - setup_attempt_payment_method_details_ideal.Bank
 * - V1.PaymentIntents.Post.Payment_method_data.Ideal.Bank
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_data.Ideal.Bank
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_data.Ideal.Bank
 * - V1.PaymentMethods.Post.Ideal.Bank
 * - V1.SetupIntents.Post.Payment_method_data.Ideal.Bank
 * - V1.SetupIntents.ByIntent.Post.Payment_method_data.Ideal.Bank
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_data.Ideal.Bank
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_data.Ideal.Bank
 */
enum DetailsIdealEnum: string
{
    case AbnAmro = 'abn_amro';
    case Adyen = 'adyen';
    case AsnBank = 'asn_bank';
    case Bunq = 'bunq';
    case Buut = 'buut';
    case Finom = 'finom';
    case Handelsbanken = 'handelsbanken';
    case Ing = 'ing';
    case Knab = 'knab';
    case Mollie = 'mollie';
    case Moneyou = 'moneyou';
    case N26 = 'n26';
    case Nn = 'nn';
    case Rabobank = 'rabobank';
    case Regiobank = 'regiobank';
    case Revolut = 'revolut';
    case SnsBank = 'sns_bank';
    case TriodosBank = 'triodos_bank';
    case VanLanschot = 'van_lanschot';
    case Yoursafe = 'yoursafe';
}
