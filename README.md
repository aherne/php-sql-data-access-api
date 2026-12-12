# Lucinda SQL Data Access

Lucinda SQL Data Access wraps PDO connections, prepared statements, transactions
and result cursors. It keeps connection configuration separate from execution
and gives callers named exceptions with database context.

Its goals are to:

- make connection ownership and transaction boundaries explicit;
- bind runtime values with an explicit `DataType`;
- expose useful result shapes without exposing the PDO connection.

## Basic input and output

![Connection settings and SQL enter a connection; typed bindings are executed
and returned as a result cursor.](docs/diagrams/readme-flow.svg)

`DataSource` consumes a `<server>` element. `Connection` opens the connection; a
prepared statement consumes SQL and typed bindings, then returns
`StatementResults`. This package executes SQL; query construction belongs to the
application or [lucinda/queries](../queries/README.md).

## Installation

```sh
composer require lucinda/sql-data-access
```

Requires PHP 8.1 or newer, SimpleXML, PDO and the PDO driver for the selected
database.

## Connection configuration

A complete document for the optional XML `Wrapper` looks like this:

```xml
<application>
    <sql>
        <server
            driver="mysql"
            host="127.0.0.1"
            port="3306"
            username="application"
            password="REPLACE_ME"
            schema="application"
            charset="utf8mb4"
        />
    </sql>
</application>
```

The document has a direct `sql/server` hierarchy. Environment selection belongs
to the caller. `DataSource` itself receives the server element, rather than the
complete document.

`driver`, `host` and `username` are mandatory attributes, including for SQLite.
Other settings include `port`, `password`, `schema`, `charset` and `file`
(SQLite), plus PDO connection options supported by
[DataSource](src/DataSource.php).

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Lucinda\SQL\Connection;
use Lucinda\SQL\DataSource;

$xml = new SimpleXMLElement(file_get_contents(__DIR__ . '/database.xml'));
$connection = new Connection();
$connection->connect(new DataSource($xml->sql->server));
```

Keep the connection for the operations that must share a transaction or lock.
`disconnect()` closes it; `keepAlive()` and `reconnect()` support explicit
connection management.

`Wrapper($xml)` also registers data sources for the existing
`ConnectionFactory::getInstance($name)` API. A single server uses the empty
lookup name; multiple servers require `name` attributes. The framework engine
provides instance-owned providers for applications that need explicit connection
injection.

## Prepared statements

Prepare the SQL, bind each value, and execute without arguments:

```php
use Lucinda\SQL\DataType;

$statement = $connection->preparedStatement();
$statement->prepare(
    'SELECT id, name FROM users WHERE email = :email'
);
$statement->bind(':email', $email, DataType::STRING);
$results = $statement->execute();
$row = $results->toRow();
```

All three `bind($parameter, $value, $dataType)` arguments are required.
`execute()` does not accept a parameter array.

| Data type | Intended value |
| --- | --- |
| `DataType::BOOLEAN` | Boolean |
| `DataType::INTEGER` | Integer |
| `DataType::NULLABLE` | SQL NULL |
| `DataType::STRING` | String |
| `DataType::STREAMED` | Large-object stream |

Bindings represent values, not table names, column names or SQL fragments.
Applications must control identifiers and SQL structure. An unprepared
`$connection->statement()->execute($sql)` is also available for fixed SQL
without runtime values.

## Results

`StatementResults` owns a forward-moving cursor. Row conversion methods consume
that cursor; execute again if separate full traversals are needed.

| Method | Result |
| --- | --- |
| `toValue()` | First field of the next row; `null` if no row remains |
| `toRow()` | Next associative row, or `null` |
| `toColumn()` | First-column values from remaining rows |
| `toMap($keyColumn, $valueColumn)` | Map from remaining rows |
| `toList()` | Remaining associative rows |
| `getAffectedRows()` | Driver-reported affected count |
| `getInsertId()` | Last generated ID converted to an integer |

Scalar representations and affected-row semantics depend on the PDO driver.

## Transactions

Creating a `Transaction` does not begin it. The caller owns begin, commit and
rollback:

```php
$transaction = $connection->transaction();
$transaction->begin();
try {
    $statement = $connection->preparedStatement();
    $statement->prepare('UPDATE users SET name = :name WHERE id = :id');
    $statement->bind(':name', $name, DataType::STRING);
    $statement->bind(':id', $id, DataType::INTEGER);
    $statement->execute();
    $transaction->commit();
} catch (Throwable $error) {
    if ($transaction->isActive()) {
        $transaction->rollback();
    }
    throw $error;
}
```

A transaction protects only statements executed through its connection.
Database-specific DDL may implicitly commit.

## Exceptions

Package exceptions live under `Lucinda\SQL\Exceptions`.

| Exception | Meaning |
| --- | --- |
| `ConfigurationException` | Missing or invalid data-source settings |
| `ConnectionException` | Connection failure; `getHostName()` gives context |
| `StatementException` | SQL preparation or execution failure; `getQuery()` gives context |
| `TransactionException` | Begin, commit or rollback failed |
| `Exception` | Invalid connection-factory lookup or connection state |

Wrapped PDO exceptions remain available through `getPrevious()`.

## Development

Initialize a disposable MySQL test database using
[tests_config/unit-tests.sql](tests_config/unit-tests.sql), then set its
connection details in
[tests_config/unit-tests.xml](tests_config/unit-tests.xml). The fixture creates
the test database and account, the `users` and `dump` tables, and seed records.

```sh
composer install
php test.php
```

Before any test writes, the runner checks that the required fixture columns
exist. A missing database, table or column reports the SQL installation and XML
configuration paths and exits with status 1. Connection and permission failures
retain their original diagnostics.

Static SQL fixtures are in `tests_config/`. Test classes mirror `src/` in
`tests/`; documented utilities use `Test\Lucinda\SQL\Support` in
`tests_support/`.

## License

MIT.
