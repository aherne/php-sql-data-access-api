<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\StatementException;

/**
 * Implements a database statement on top of PDO.
 */
final class Statement
{
    /**
     * Variable containing an instance of PDO class.
     *
     * @var \PDO pdo
     */
    protected $pdo;

    /**
     * Creates a SQL statement object.
     *
     * @param \PDO $pdo PDO connection used for statement execution
     */
    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Quotes a string for use in a query.
     *
     * @param string $value Value associated with the selected entry
     * @return string Resolved quote produced by this statement
     * @throws StatementException If the SQL driver rejects quoting
     */
    public function quote($value): string
    {
        try {
            $quoted = $this->pdo->quote($value);
        } catch (\PDOException $error) {
            throw new StatementException(
                $error->getMessage(),
                (int) $error->getCode(),
                $error
            );
        }
        if ($quoted === false) {
            throw new StatementException('The SQL driver cannot quote values');
        }
        return $quoted;
    }

    /**
     * Executes a query.
     *
     * @param string $query SQL statement associated with the operation or
     * failure
     * @throws StatementException If query execution fails
     * @return StatementResults Assertion result carrying the check outcome and
     * diagnostic label
     */
    public function execute(string $query): StatementResults
    {
        $stmt = null;
        try {
            $stmt = $this->pdo->query($query);
        } catch (\PDOException $e) {
            $exception = new StatementException(
                $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
            $exception->setQuery($query);
            throw $exception;
        }
        if ($stmt === false) {
            $exception = new StatementException('Cannot execute SQL statement');
            $exception->setQuery($query);
            throw $exception;
        }
        return new StatementResults($this->pdo, $stmt);
    }
}
