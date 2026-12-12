<?php

namespace Lucinda\SQL\Exceptions;

use Lucinda\SQL\Connection;

/**
 * Exception thrown when connection to an SQL server fails
 */
final class ConnectionException extends \Exception
{
    /**
     * Host associated with the failed SQL connection
     */
    protected string $hostName = "";

    /**
     * Sets sql server host name in which error has occurred.
     *
     * @param string $hostName Host associated with the failed SQL connection
     */
    public function setHostName(string $hostName): void
    {
        $this->hostName = $hostName;
    }

    /**
     * Gets sql server host name in which error has occurred.
     *
     * @return string Host associated with the failed SQL connection
     */
    public function getHostName(): string
    {
        return $this->hostName;
    }
}
