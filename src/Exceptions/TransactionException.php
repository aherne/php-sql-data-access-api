<?php

namespace Lucinda\SQL\Exceptions;

use Lucinda\SQL\Transaction;

/**
 * Reports a native database failure during a transaction operation.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class TransactionException extends \RuntimeException
{
}
