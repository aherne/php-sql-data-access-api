<?php

namespace Test\Lucinda\SQL;

use Lucinda\SQL\Connection;
use Lucinda\SQL\DataSource;
use Lucinda\SQL\DataType;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Integers;
use Lucinda\UnitTest\Validator\Strings;

class StatementResultsTest
{
    private Connection $connection;

    public function __construct()
    {
        $xml = \simplexml_load_file(dirname(
            __DIR__
        ) . '/tests_config/unit-tests.xml');
        $this->connection = new Connection();
        $this->connection->connect(new DataSource($xml->sql->server));
    }

    public function getInsertId()
    {
        $statement = $this->connection->preparedStatement();
        $statement->prepare("INSERT INTO dump (value) VALUES (:value)");
        $statement->bind(":value", (string) \microtime(true), DataType::STRING);
        return (new Integers(
            $statement->execute()->getInsertId()
        ))->assertGreater(0);
    }

    public function getAffectedRows()
    {
        $insert = $this->connection->preparedStatement();
        $insert->prepare("INSERT INTO dump (value) VALUES (:value)");
        $insert->bind(":value", (string) \microtime(true), DataType::STRING);
        $id = $insert->execute()->getInsertId();

        $update = $this->connection->preparedStatement();
        $update->prepare("UPDATE dump SET value=:value WHERE id=:id");
        $update->bind(":value", (string) \microtime(true), DataType::STRING);
        $update->bind(":id", $id, DataType::INTEGER);
        return (new Integers(
            $update->execute()->getAffectedRows()
        ))->assertEquals(1);
    }

    public function toValue()
    {
        $statement = $this->connection->preparedStatement();
        $statement->prepare("SELECT first_name FROM users WHERE id=:id");
        $statement->bind(":id", 1, DataType::INTEGER);
        return (new Strings(
            $statement->execute()->toValue()
        ))->assertEquals("John");
    }

    public function toRow()
    {
        $statement = $this->connection->preparedStatement();
        $statement->prepare("SELECT * FROM users WHERE id=:id");
        $statement->bind(":id", 1, DataType::INTEGER);
        return (new Arrays(
            $statement->execute()->toRow()
        ))->assertEquals(
            ["id" => 1, "first_name" => "John", "last_name" => "Doe"]
        );
    }

    public function toColumn()
    {
        $statement = $this->connection->preparedStatement();
        $statement->prepare(
            "SELECT first_name FROM users WHERE last_name=:last_name ORDER BY id"
        );
        $statement->bind(":last_name", "Doe", DataType::STRING);
        return (new Arrays(
            $statement->execute()->toColumn()
        ))->assertEquals(["John", "Jane"]);
    }

    public function toMap()
    {
        $statement = $this->connection->preparedStatement();
        $statement->prepare(
            "SELECT first_name, last_name FROM users WHERE last_name=:last_name ORDER BY id"
        );
        $statement->bind(":last_name", "Doe", DataType::STRING);
        return (new Arrays(
            $statement->execute()->toMap("first_name", "last_name")
        ))->assertEquals(["John" => "Doe", "Jane" => "Doe"]);
    }

    public function toList()
    {
        $statement = $this->connection->preparedStatement();
        $statement->prepare(
            "SELECT * FROM users WHERE last_name=:last_name ORDER BY id"
        );
        $statement->bind(":last_name", "Doe", DataType::STRING);
        return (new Arrays($statement->execute()->toList()))->assertEquals([
            ["id" => 1, "first_name" => "John", "last_name" => "Doe"],
            ["id" => 2, "first_name" => "Jane", "last_name" => "Doe"]
        ]);
    }
}
