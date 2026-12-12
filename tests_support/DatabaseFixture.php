<?php

namespace Test\Lucinda\SQL\Support;

use Lucinda\SQL\Connection;
use Lucinda\SQL\DataSource;
use Lucinda\SQL\Exceptions\ConfigurationException;
use Lucinda\SQL\Exceptions\ConnectionException;
use Lucinda\SQL\Exceptions\StatementException;

/**
 * Checks required fixture columns before the suite performs database writes
 */
final class DatabaseFixture
{
    /** Test connection settings read from the package's runner configuration */
    private DataSource $dataSource;

    /**
     * Captures the configured test database without opening a connection
     *
     * @param DataSource $dataSource Connection settings used by the test suite
     */
    public function __construct(DataSource $dataSource)
    {
        $this->dataSource = $dataSource;
    }

    /**
     * Probes fixture structure with empty read-only projections
     *
     * @throws ConfigurationException If the database, tables or columns differ
     * @throws ConnectionException If the configured server cannot be reached
     * @throws StatementException If access or another query operation fails
     */
    public function validate(): void
    {
        $connection = new Connection();
        try {
            $connection->connect($this->dataSource);
            $statement = $connection->statement();
            $statement->execute(
                'SELECT id, first_name, last_name FROM users WHERE 1=0'
            );
            $statement->execute('SELECT id, value FROM dump WHERE 1=0');
        } catch (ConnectionException | StatementException $error) {
            if ($this->isMissingSchema($error)) {
                throw new ConfigurationException(
                    'Test database schema is missing or incompatible. '
                    . 'Initialize a dedicated test database using '
                    . 'tests_config/unit-tests.sql, then configure '
                    . 'tests_config/unit-tests.xml and rerun php test.php.',
                    0,
                    $error
                );
            }
            throw $error;
        } finally {
            $connection->disconnect();
        }
    }

    /**
     * Recognizes fixture installation failures without masking other errors
     *
     * @param \Throwable $error Wrapped connection or projection failure
     * @return bool Whether a required MySQL database, table or column is absent
     */
    private function isMissingSchema(\Throwable $error): bool
    {
        $previous = $error->getPrevious();
        if (!$previous instanceof \PDOException) {
            return false;
        }
        return in_array($previous->getCode(), ['42S02', '42S22'], true)
            || ($previous->errorInfo[1] ?? null) === 1049;
    }
}
