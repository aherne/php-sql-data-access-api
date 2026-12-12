<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\ConnectionException;
use Lucinda\SQL\Exceptions\Exception;

/**
 * Implements a singleton factory for multiple SQL servers connection.
 */
final class ConnectionFactory
{
    /**
     * Stores open connections.
     *
     * @var array<string,Connection>
     */
    private static array $instances = [];

    /**
     * Stores registered data sources.
     *
     * @var array<string,DataSource>
     */
    private static array $dataSources = [];

    /**
     * Native PDO connection retained by the connection factory
     *
     * @var Connection
     */
    private Connection $databaseConnection;

    /**
     * Registers a data source object encapsulating connection info based on
     * unique server identifier.
     *
     * @param string $serverName Unique identifier of server you will be
     * connecting to.
     * @param DataSource $dataSource Connection settings for the selected server
     */
    public static function setDataSource(
        string $serverName,
        DataSource $dataSource
    ): void {
        self::$dataSources[$serverName] = $dataSource;
    }

    /**
     * Opens connection to database server (if not already open) according to
     * DataSource and returns an object of that connection to delegate
     * operations to.
     *
     * @param string $serverName Unique identifier of server you will be
     * connecting to.
     * @throws ConnectionException | Exception If connection to database server
     * fails.
     * @return Connection Shared connection factory retaining PDO connections by
     * their settings
     */
    public static function getInstance(string $serverName): Connection
    {
        if (!isset(self::$instances[$serverName])) {
            self::$instances[$serverName] = new ConnectionFactory($serverName);
        }
        return self::$instances[$serverName]->getConnection();
    }


    /**
     * Connects to database automatically.
     *
     * @param string $serverName Unique identifier of server you will be
     * connecting to.
     * @throws ConnectionException | Exception If connection to database server
     * fails.
     */
    private function __construct(string $serverName)
    {
        if (!isset(self::$dataSources[$serverName])) {
            throw new Exception("Datasource not set for: " . $serverName);
        }
        $this->databaseConnection = new Connection();
        $this->databaseConnection->connect(self::$dataSources[$serverName]);
    }

    /**
     * Internal utility to get connection.
     *
     * @return Connection Native PDO connection retained by the connection
     * factory
     */
    private function getConnection(): Connection
    {
        return $this->databaseConnection;
    }

    /**
     * Disconnects from database server automatically.
     */
    public function __destruct()
    {
        try {
            if (!empty($this->databaseConnection)) {
                $this->databaseConnection->disconnect();
            }
        } catch (\Exception) {
        }
    }
}
