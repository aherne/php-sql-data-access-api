<?php

namespace Lucinda\SQL;

use Lucinda\SQL\Exceptions\ConfigurationException;

/**
 * Reads server tags from XML into DataSource objects and injects latter into
 * ConnectionSingleton/ConnectionFactory classes to be used in querying later on
 */
final class Wrapper
{
    /**
     * Binds SQL Data Access API to XML based on development environment and
     * sets DataSource for later querying
     *
     * @param \SimpleXMLElement $xml XML element containing the settings
     * consumed by this component
     * @throws ConfigurationException If XML is improperly configured.
     */
    public function __construct(\SimpleXMLElement $xml)
    {
        $xml = $xml->sql;
        if (!empty($xml)) {
            if (!$xml->server) {
                throw new ConfigurationException(
                    "Server not set for environment!"
                );
            }

            $dataSources = $this->getDataSources($xml);
            foreach ($dataSources as $serverName => $dataSource) {
                ConnectionFactory::setDataSource($serverName, $dataSource);
            }
        }
    }

    /**
     * Gets data sources to inject
     *
     * @param \SimpleXMLElement $xml XML element containing the settings
     * consumed by this component
     * @return array<string, DataSource> Connection definitions indexed by
     * configured server name
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     */
    private function getDataSources(\SimpleXMLElement $xml): array
    {
        $output = [];
        $xml = (array) $xml;
        if (is_array($xml["server"])) {
            foreach ($xml["server"] as $element) {
                $name = (string) $element["name"];
                if (!$name) {
                    throw new ConfigurationException(
                        "Attribute 'name' is mandatory for 'server' tag"
                    );
                }
                $output[$name] = new DataSource($element);
            }
        } else {
            $output[""] = new DataSource($xml["server"]);
        }
        return $output;
    }
}
