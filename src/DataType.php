<?php

namespace Lucinda\SQL;

/**
 * Defines accepted data types wrapping PDO constants
 */
enum DataType: int
{
    case BOOLEAN = \PDO::PARAM_BOOL;
    case INTEGER = \PDO::PARAM_INT;
    case NULLABLE = \PDO::PARAM_NULL;
    case STRING = \PDO::PARAM_STR;
    case STREAMED = \PDO::PARAM_LOB;
}
