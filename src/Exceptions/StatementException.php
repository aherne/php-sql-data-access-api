<?php

namespace Lucinda\SQL\Exceptions;

use Lucinda\SQL\Statement;

/**
 * Exception thrown when SQL statement executed is invalid.
 */
final class StatementException extends \Exception
{
    /**
     * SQL statement associated with the operation or failure
     */
    protected string $query = "";

    /**
     * Gets value of sql statement that failed
     *
     * @param string $query SQL statement associated with the operation or
     * failure
     */
    public function setQuery(string $query): void
    {
        $this->query = $query;
    }

    /**
     * Gets value of sql statement that failed
     *
     * @return string SQL statement associated with the operation or failure
     */
    public function getQuery(): string
    {
        return $this->query;
    }
}
