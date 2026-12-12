<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\StatementException;
use Lucinda\SQL\Exceptions\Exception;

/**
 * Implements statement results parsing on top of PDO.
 */
final class StatementResults
{
    /**
     * Variable containing an instance of PDO class.
     *
     * @var \PDO PDO
     */
    private \PDO $pdo;

    /**
     * Variable containing an instance of PDOStatement class.
     *
     * @var \PDOStatement PDO
     */
    private \PDOStatement $pdoStatement;

    /**
     * Creates an object of statement results.
     *
     * @param \PDO $pdo PDO connection used for statement execution
     * @param \PDOStatement $pdoStatement Executed PDO statement whose results
     * are being read
     */
    public function __construct(\PDO $pdo, \PDOStatement $pdoStatement)
    {
        $this->pdo = $pdo;
        $this->pdoStatement = $pdoStatement;
    }

    /**
     * Returns autoincremented id following last SQL INSERT statement.
     *
     * @throws StatementException If the driver cannot read the result
     * @return int Identifier returned by the connection for the last inserted
     * row
     */
    public function getInsertId(): int
    {
        try {
            return (int) $this->pdo->lastInsertId();
        } catch (\PDOException $error) {
            throw $this->failure($error);
        }
    }

    /**
     * Returns the number of rows affected by the last SQL INSERT/UPDATE/DELETE
     * statement
     *
     * @throws StatementException If the driver cannot read the result
     * @return integer Number of rows affected by the completed SQL statement
     */
    public function getAffectedRows(): int
    {
        try {
            return $this->pdoStatement->rowCount();
        } catch (\PDOException $error) {
            throw $this->failure($error);
        }
    }

    /**
     * Fetches first value of first row from ResultSet.
     *
     * @throws StatementException If the driver cannot read the result
     * @return mixed Resolved to value produced by this statement results
     */
    public function toValue(): mixed
    {
        $row = $this->fetch(\PDO::FETCH_NUM);

        return $row === false ? null : $row[0];
    }

    /**
     * Fetches row from ResultSet.
     *
     * @throws StatementException If the driver cannot read the result
     * @return array<string, mixed>|null Ordered values assembled by this
     * statement results
     */
    public function toRow(): ?array
    {
        $result = $this->fetch(\PDO::FETCH_ASSOC);
        return ($result !== false ? $result : null);
    }

    /**
     * Fetches first column of all rows from ResultSet.
     *
     * @throws StatementException If the driver cannot read the result
     * @return string[] Ordered values assembled by this statement results
     */
    public function toColumn(): array
    {
        try {
            return $this->pdoStatement->fetchAll(\PDO::FETCH_COLUMN, 0);
        } catch (\PDOException $error) {
            throw $this->failure($error);
        }
    }

    /**
     * Fetches all rows from Resultset into a mapping that has row value of
     * $columnKeyName as key and row value of $columnValueName as value.
     *
     * @param string $columnKeyName Column whose values become the resulting map
     * keys
     * @param string $columnValueName Column whose values become the resulting
     * map values
     * @throws StatementException If the driver cannot read the result
     * @return array<mixed> Ordered values assembled by this statement results
     */
    public function toMap(string $columnKeyName, string $columnValueName): array
    {
        $output = array();
        while ($row = $this->fetch(\PDO::FETCH_ASSOC)) {
            $output[$row[$columnKeyName]] = $row[$columnValueName];
        }
        return $output;
    }

    /**
     * Fetches all rows from Resultset into a numeric array.
     *
     * @throws StatementException If the driver cannot read the result
     * @return array<mixed> Ordered values assembled by this statement results
     */
    public function toList(): array
    {
        try {
            return $this->pdoStatement->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $error) {
            throw $this->failure($error);
        }
    }
    /**
     * Reads one row while retaining the SQL failure and its original cause.
     *
     * @param int $mode Native PDO fetch mode selected by this result object
     * @throws StatementException If the driver cannot read the result
     * @return array<mixed>|false Row or end of the result set
     */
    private function fetch(int $mode): array|false
    {
        try {
            return $this->pdoStatement->fetch($mode);
        } catch (\PDOException $error) {
            throw $this->failure($error);
        }
    }

    /**
     * Attaches the executed query to a driver failure for error routing.
     *
     * @param \PDOException $error Original driver exception
     * @return StatementException Owned exception retaining the original cause
     */
    private function failure(\PDOException $error): StatementException
    {
        $exception = new StatementException(
            $error->getMessage(),
            (int) $error->getCode(),
            $error
        );
        $exception->setQuery($this->pdoStatement->queryString);
        return $exception;
    }
}
