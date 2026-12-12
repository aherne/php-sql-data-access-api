<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\ConfigurationException;

/**
 * Encapsulates connection information to an SQL server
 */
final class DataSource
{
    /**
     * Configured database driver identifier
     */
    private string $driverName;
    /**
     * Server host name or address used for the connection
     */
    private string $host;
    /**
     * Port used to connect to the server
     */
    private int $port;
    /**
     * User name supplied for authentication
     */
    private string $userName;
    /**
     * Secret used to authenticate the connection
     */
    private string $password;
    /**
     * Default database schema selected for the connection
     */
    private string $schema;
    /**
     * Character encoding used for the representation
     */
    private string $charset;
    /**
     * File or stream selected for this operation
     */
    private string $file;
    /**
     * Native driver options indexed by option constant
     *
     * @var array<int,int>
     */
    private array $driverOptions = [];

    /**
     * Detects data source information.
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     */
    public function __construct(\SimpleXMLElement $databaseInfo)
    {
        $this->setDriverName($databaseInfo);
        $this->setDriverOptions($databaseInfo);
        $this->setHost($databaseInfo);
        $this->setPort($databaseInfo);
        $this->setUserName($databaseInfo);
        $this->setPassword($databaseInfo);
        $this->setSchema($databaseInfo);
        $this->setCharset($databaseInfo);
        $this->setFile($databaseInfo);

        if (!$this->driverName || !$this->host || !$this->userName) {
            throw new ConfigurationException(
                "Attributes are mandatory: driver, host, username!"
            );
        }
    }

    /**
     * Sets database server vendor.
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setDriverName(\SimpleXMLElement $databaseInfo): void
    {
        $this->driverName = (string) $databaseInfo["driver"];
    }

    /**
     * Gets database server vendor.
     *
     * @return string Configured database driver identifier
     */
    public function getDriverName(): string
    {
        return $this->driverName;
    }

    /**
     * Sets database server vendor PDO connection options
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setDriverOptions(\SimpleXMLElement $databaseInfo): void
    {
        $this->driverOptions[\PDO::ATTR_ERRMODE] = \PDO::ERRMODE_EXCEPTION;
        if (isset($databaseInfo["autocommit"])) {
            $this->driverOptions[\PDO::ATTR_AUTOCOMMIT]
                = ((string) $databaseInfo["autocommit"] ? 1 : 0);
        }
        if (isset($databaseInfo["persistent"])) {
            $this->driverOptions[\PDO::ATTR_PERSISTENT]
                = ((string) $databaseInfo["persistent"] ? 1 : 0);
        }
        if (!empty($databaseInfo["timeout"])) {
            $this->driverOptions[\PDO::ATTR_TIMEOUT]
                = (int) $databaseInfo["timeout"];
        }
    }

    /**
     * Gets database server vendor PDO connection options
     *
     * @return array<int,int> Native driver options indexed by option constant
     */
    public function getDriverOptions(): array
    {
        return $this->driverOptions;
    }

    /**
     * Sets database server host name
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setHost(\SimpleXMLElement $databaseInfo): void
    {
        $this->host = (string) $databaseInfo["host"];
    }

    /**
     * Gets database server host name
     *
     * @return string Server host name or address used for the connection
     */
    public function getHost(): string
    {
        return $this->host;
    }

    /**
     * Sets database server port
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setPort(\SimpleXMLElement $databaseInfo): void
    {
        $this->port = (int) $databaseInfo["port"];
    }

    /**
     * Gets database server port
     *
     * @return integer Port used to connect to the server
     */
    public function getPort(): int
    {
        return $this->port;
    }

    /**
     * Sets database server user name
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setUserName(\SimpleXMLElement $databaseInfo): void
    {
        $this->userName = (string) $databaseInfo["username"];
    }

    /**
     * Gets database server user name
     *
     * @return string User name supplied for authentication
     */
    public function getUserName(): string
    {
        return $this->userName;
    }

    /**
     * Sets database server password
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setPassword(\SimpleXMLElement $databaseInfo): void
    {
        $this->password = (string) $databaseInfo["password"];
    }

    /**
     * Gets database server user password
     *
     * @return string Secret used to authenticate the connection
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Sets database server default schema
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setSchema(\SimpleXMLElement $databaseInfo): void
    {
        $this->schema = (string) $databaseInfo["schema"];
    }

    /**
     * Gets database server default schema
     *
     * @return string Default database schema selected for the connection
     */
    public function getSchema(): string
    {
        return $this->schema;
    }

    /**
     * Sets database server default charset
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setCharset(\SimpleXMLElement $databaseInfo): void
    {
        $this->charset = (string) $databaseInfo["charset"];
    }

    /**
     * Gets database server default charset.
     *
     * @return string Character encoding used for the representation
     */
    public function getCharset(): string
    {
        return $this->charset;
    }

    /**
     * Sets SQLLite file where DB is stored
     *
     * @param \SimpleXMLElement $databaseInfo XML element containing the
     * selected connection settings
     * @return void No return value
     */
    private function setFile(\SimpleXMLElement $databaseInfo): void
    {
        $this->file = (string) $databaseInfo["file"];
    }

    /**
     * Gets SQLLite file where DB is store
     *
     * @return string File or stream selected for this operation
     */
    public function getFile(): string
    {
        return $this->file;
    }
}
