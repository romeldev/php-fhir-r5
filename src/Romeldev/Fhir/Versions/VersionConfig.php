<?php declare(strict_types=1);

namespace Romeldev\Fhir\Versions;

/*!
 * This class was generated with the PHPFHIR library (https://github.com/dcarbone/php-fhir) using
 * class definitions from HL7 FHIR (https://www.hl7.org/fhir/)
 * 
 * Class creation date: April 24th, 2026 21:30+0000
 * 
 * PHPFHIR Copyright:
 * 
 * Copyright 2016-2026 Daniel Carbone (daniel.p.carbone@gmail.com)
 * 
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 * 
 *        http://www.apache.org/licenses/LICENSE-2.0
 * 
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 * 
 */

use Romeldev\Fhir\Encoding\SerializeConfig;
use Romeldev\Fhir\Encoding\UnserializeConfig;

class VersionConfig implements VersionConfigInterface
{
    /** @var \Romeldev\Fhir\Encoding\UnserializeConfig */
    private UnserializeConfig $_unserializeConfig;

    /** @var \Romeldev\Fhir\Encoding\SerializeConfig */
    private SerializeConfig $_serializeConfig;

    /**
     * VersionConfig constructor.
     * @param null|array|\Romeldev\Fhir\Encoding\SerializeConfig $serializeConfig
     * @param null|array|\Romeldev\Fhir\Encoding\UnserializeConfig $unserializeConfig
     */
    public function __construct($unserializeConfig = null,
                                $serializeConfig = null)
    {
        if (null === $unserializeConfig) {
            $unserializeConfig = new UnserializeConfig();
        }
        $this->setUnserializeConfig($unserializeConfig);
        if (null === $serializeConfig) {
            $serializeConfig = new SerializeConfig();
        }
        $this->setSerializeConfig($serializeConfig);
    }

    /**
     * @param array|\Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @return self
     */
    public function setUnserializeConfig($config): self
    {
        if (is_array($config)) {
            $config = new UnserializeConfig(
                $config['libxmlOpts'] ?? null,
                $config['jsonDecodeMaxDepth'] ?? null,
                $config['jsonDecodeOpts'] ?? null,
            );
        }
        $this->_unserializeConfig = $config;
        return $this;
    }

    /**
     * @return \Romeldev\Fhir\Encoding\UnserializeConfig
     */
    public function getUnserializeConfig(): UnserializeConfig
    {
        return $this->_unserializeConfig;
    }

    /**
     * @param array|\Romeldev\Fhir\Encoding\SerializeConfig $config
     * @return self
     */
    public function setSerializeConfig($config): self
    {
        if (is_array($config)) {
            $config = new SerializeConfig(
                $config['overrideSourceXMLNS'] ?? null,
                $config['rootXMLNS'] ?? null,
                $config['xhtmlLibxmlOpts'] ?? null,
            );
        }
        $this->_serializeConfig = $config;
        return $this;
    }

    /**
     * @return \Romeldev\Fhir\Encoding\SerializeConfig
     */
    public function getSerializeConfig(): SerializeConfig
    {
        return $this->_serializeConfig;
    }
}
