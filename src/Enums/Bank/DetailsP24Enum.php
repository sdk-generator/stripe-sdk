<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Bank;

/**
 * The customer's bank. Can be one of `ing`, `citi_handlowy`, `tmobile_usbugi_bankowe`, `plus_bank`, `etransfer_pocztowy24`, `banki_spbdzielcze`, `bank_nowy_bfg_sa`, `getin_bank`, `velobank`, `blik`, `noble_pay`, `ideabank`, `envelobank`, `santander_przelew24`, `nest_przelew`, `mbank_mtransfer`, `inteligo`, `pbac_z_ipko`, `bnp_paribas`, `credit_agricole`, `toyota_bank`, `bank_pekao_sa`, `volkswagen_bank`, `bank_millennium`, `alior_bank`, or `boz`.
 *
 * Used by:
 * - payment_method_details_p24.Bank
 * - payment_method_details_payment_record_p24.Bank
 * - payment_method_p24.Bank
 * - V1.PaymentIntents.Post.Payment_method_data.P24.Bank
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_data.P24.Bank
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_data.P24.Bank
 * - V1.PaymentMethods.Post.P24.Bank
 * - V1.SetupIntents.Post.Payment_method_data.P24.Bank
 * - V1.SetupIntents.ByIntent.Post.Payment_method_data.P24.Bank
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_data.P24.Bank
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_data.P24.Bank
 */
enum DetailsP24Enum: string
{
    case AliorBank = 'alior_bank';
    case BankMillennium = 'bank_millennium';
    case BankNowyBfgSa = 'bank_nowy_bfg_sa';
    case BankPekaoSa = 'bank_pekao_sa';
    case BankiSpbdzielcze = 'banki_spbdzielcze';
    case Blik = 'blik';
    case BnpParibas = 'bnp_paribas';
    case Boz = 'boz';
    case CitiHandlowy = 'citi_handlowy';
    case CreditAgricole = 'credit_agricole';
    case Envelobank = 'envelobank';
    case EtransferPocztowy24 = 'etransfer_pocztowy24';
    case GetinBank = 'getin_bank';
    case Ideabank = 'ideabank';
    case Ing = 'ing';
    case Inteligo = 'inteligo';
    case MbankMtransfer = 'mbank_mtransfer';
    case NestPrzelew = 'nest_przelew';
    case NoblePay = 'noble_pay';
    case PbacZIpko = 'pbac_z_ipko';
    case PlusBank = 'plus_bank';
    case SantanderPrzelew24 = 'santander_przelew24';
    case TmobileUsbugiBankowe = 'tmobile_usbugi_bankowe';
    case ToyotaBank = 'toyota_bank';
    case Velobank = 'velobank';
    case VolkswagenBank = 'volkswagen_bank';
}
