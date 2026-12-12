<?php

namespace Test\Lucinda\SQL\Exceptions;

use Lucinda\SQL\Exceptions\TransactionException;
use Lucinda\UnitTest\Validator\Booleans;
use Lucinda\UnitTest\Validator\Strings;

final class TransactionExceptionTest
{
    public function preservesCatchContract(): array
    {
        $cause = new \RuntimeException('native failure');
        $error = new TransactionException('storage failure', 7, $cause);
        return [
            (new Booleans($error instanceof \RuntimeException))->assertTrue(),
            (new Booleans($error->getPrevious() === $cause))->assertTrue(),
            (new Strings($error->getMessage()))->assertEquals(
                'storage failure'
            ),
        ];
    }
}
