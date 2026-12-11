<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Bank;

/**
 * The customer's bank. Can be one of `affin_bank`, `agrobank`, `alliance_bank`, `ambank`, `bank_islam`, `bank_muamalat`, `bnp_paribas`, `bank_rakyat`, `bsn`, `cimb`, `citibank`, `hong_leong_bank`, `hsbc`, `kfh`, `maybank2u`, `ocbc`, `public_bank`, `rhb`, `standard_chartered`, `uob`, `deutsche_bank`, `maybank2e`, `mbsb_bank`, `pb_enterprise`, or `bank_of_china`.
 *
 * Used by:
 * - payment_method_details_fpx.Bank
 * - payment_method_fpx.Bank
 * - V1.PaymentIntents.Post.Payment_method_data.Fpx.Bank
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_data.Fpx.Bank
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_data.Fpx.Bank
 * - V1.PaymentMethods.Post.Fpx.Bank
 * - V1.SetupIntents.Post.Payment_method_data.Fpx.Bank
 * - V1.SetupIntents.ByIntent.Post.Payment_method_data.Fpx.Bank
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_data.Fpx.Bank
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_data.Fpx.Bank
 */
enum DetailsFpxEnum: string
{
    case AffinBank = 'affin_bank';
    case Agrobank = 'agrobank';
    case AllianceBank = 'alliance_bank';
    case Ambank = 'ambank';
    case BankIslam = 'bank_islam';
    case BankMuamalat = 'bank_muamalat';
    case BankOfChina = 'bank_of_china';
    case BankRakyat = 'bank_rakyat';
    case BnpParibas = 'bnp_paribas';
    case Bsn = 'bsn';
    case Cimb = 'cimb';
    case Citibank = 'citibank';
    case DeutscheBank = 'deutsche_bank';
    case HongLeongBank = 'hong_leong_bank';
    case Hsbc = 'hsbc';
    case Kfh = 'kfh';
    case Maybank2e = 'maybank2e';
    case Maybank2u = 'maybank2u';
    case MbsbBank = 'mbsb_bank';
    case Ocbc = 'ocbc';
    case PbEnterprise = 'pb_enterprise';
    case PublicBank = 'public_bank';
    case Rhb = 'rhb';
    case StandardChartered = 'standard_chartered';
    case Uob = 'uob';
}
