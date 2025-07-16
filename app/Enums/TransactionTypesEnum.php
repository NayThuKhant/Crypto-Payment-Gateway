<?php

namespace App\Enums;

enum TransactionTypesEnum: string
{
    case DEPOSIT = 'Deposit';
    case WITHDRAWAL = 'Withdrawal';
}
