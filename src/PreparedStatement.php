<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\Exception;
use Lucinda\SQL\Exceptions\StatementException;

/**
 * Implements a database prepared statement on top of PDO.
 */
final class PreparedStatement
{
    /**
     * Variable containing an instance of PDO class.
     *
     * @var \PDO PDO
     */
    protected \PDO $pdo;

    /**
     * Variable containing an instance of PDOStatement class.
     *
     * @var \PDOStatement PDO
     */
    protected \PDOStatement $pdoStatement;

    /**
     * Statement to be prepared.
     *
     * @var string $pendingStatement
     */
    protected string $pendingStatement = "";

    /**
     * Creates a SQL prepared statement object automatically.
     *
     * @param \PDO $pdo PDO connection used for statement execution
     */
    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Prepares a statement for execution.
     *
     * @param string $query SQL statement associated with the operation or
     * failure
     * @throws StatementException If prepare fails
     */
    public function prepare(string $query): void
    {
        try {
            $pdoStatement = $this->pdo->prepare($query);
        } catch (\PDOException $e) {
            $exception = new StatementException(
                $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
            $exception->setQuery($query);
            throw $exception;
        }

        if ($pdoStatement === false) {
            $exception = new StatementException('Cannot prepare SQL statement');
            $exception->setQuery($query);
            throw $exception;
        }
        $this->pendingStatement = $query;
        $this->pdoStatement = $pdoStatement;
    }

    /**
     * Binds a value to a prepared statement.
     *
     * @param string $parameter Named placeholder receiving the bound value
     * @param mixed $value Value associated with the selected entry
     * @param DataType $dataType Binding type passed to the driver
     * @throws Exception If developer tries to bind a parameter to a query that
     * wasn't prepared.
     */
    public function bind(
        string $parameter,
        mixed $value,
        DataType $dataType
    ): void {
        if (!$this->pendingStatement) {
            throw new Exception(
                "Cannot bind anything on a statement that hasn't been prepared!"
            );
        }
        try {
            $bound = $this->pdoStatement->bindValue(
                $parameter,
                $value,
                $dataType->value
            );
        } catch (\PDOException | \ValueError $error) {
            $exception = new StatementException(
                $error->getMessage(),
                (int) $error->getCode(),
                $error
            );
            $exception->setQuery($this->pendingStatement);
            throw $exception;
        }
        if (!$bound) {
            $exception = new StatementException('Cannot bind SQL parameter');
            $exception->setQuery($this->pendingStatement);
            throw $exception;
        }
    }

    /**
     * Executes a prepared statement.
     *
     * @return StatementResults Assertion result carrying the check outcome and
     * diagnostic label
     * @throws Exception If developer tries to execute a query that wasn't
     * prepared.
     * @throws StatementException If query execution fails.
     */
    public function execute(): StatementResults
    {
        if (!$this->pendingStatement) {
            throw new Exception(
                "Cannot execute a statement that hasn't been prepared!"
            );
        }
        try {
            $executed = $this->pdoStatement->execute();
        } catch (\PDOException $e) {
            $exception = new StatementException(
                $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
            $exception->setQuery($this->pendingStatement);
            throw $exception;
        }
        if (!$executed) {
            $exception = new StatementException('Cannot execute SQL statement');
            $exception->setQuery($this->pendingStatement);
            throw $exception;
        }
        return new StatementResults($this->pdo, $this->pdoStatement);
    }
}
