<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\TransactionException;

/**
 * Encapsulates transaction operations on top of a PDO object
 */
final class Transaction
{
    /**
     * Variable containing a PDO instance this class relies on.
     *
     * @var \PDO $pdo
     */
    private \PDO $pdo;

    /**
     * Sets up a database transaction.
     *
     * @param \PDO $pdo PDO connection used for statement execution
     */
    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Starts a transaction
     *
     * @return void
     * @throws TransactionException If the native connection rejects begin
     */
    public function begin(): void
    {
        try {
            $this->pdo->beginTransaction();
        } catch (\PDOException $error) {
            throw new TransactionException(
                'Cannot begin transaction',
                0,
                $error
            );
        }
    }

    /**
     * Commits transaction.
     *
     * @return void
     * @throws TransactionException If the native connection rejects commit
     */
    public function commit(): void
    {
        try {
            $this->pdo->commit();
        } catch (\PDOException $error) {
            throw new TransactionException(
                'Cannot commit transaction',
                0,
                $error
            );
        }
    }

    /**
     * Rolls back transaction.
     *
     * @return void
     * @throws TransactionException If the native connection rejects rollback
     */
    public function rollback(): void
    {
        try {
            $this->pdo->rollBack();
        } catch (\PDOException $error) {
            throw new TransactionException(
                'Cannot roll back transaction',
                0,
                $error
            );
        }
    }

    /**
     * Checks if we are in a transaction already.
     *
     * @return bool True when active holds for the current state
     * @throws TransactionException If native transaction state cannot be read
     */
    public function isActive(): bool
    {
        try {
            return $this->pdo->inTransaction();
        } catch (\PDOException $error) {
            throw new TransactionException(
                'Cannot inspect transaction state',
                0,
                $error
            );
        }
    }
}
