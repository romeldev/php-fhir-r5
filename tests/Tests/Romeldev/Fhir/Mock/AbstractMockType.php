<?php declare(strict_types=1);

namespace Tests\Romeldev\Fhir\Mock;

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

use Romeldev\Fhir\FHIRVersion;
use Romeldev\Fhir\Types\TypeInterface;

abstract class AbstractMockType implements TypeInterface
{
    use MockJSONFieldExtractorTrait;

    public const DEFAULT_MOCK_VERSION_NAME = 'mock';
    public const DEFAULT_MOCK_SEMANTIC_VERSION = 'v99.99.99';

    protected string $_name;
    protected FHIRVersion $_fhirVersion;

    public function __construct(string $name,
                                string $versionName = self::DEFAULT_MOCK_VERSION_NAME,
                                string $semanticVersion = self::DEFAULT_MOCK_SEMANTIC_VERSION,
                                ?string $preRelease = null)
    {
        $this->_name = $name;

        $shortVersion = ltrim($semanticVersion, 'v');
        switch (substr_count($shortVersion, '.')) {
            case 1:
                $shortVersion = $shortVersion;
                break;
            case 2:
                $shortVersion = substr($shortVersion, 0, strrpos($shortVersion, '.'));
                break;
            default:
                $shortVersion = implode('.', array_chunk(explode('.', $shortVersion), 2)[0]);
                break;
        }

        $this->_fhirVersion = new FHIRVersion(
            $versionName,
            $semanticVersion,
            $shortVersion,
            intval(sprintf("%'.-08s", str_replace(['v', '.'], '', $semanticVersion))),
            $preRelease,
        );
    }

    public function _getFHIRTypeName(): string
    {
        return $this->_name;
    }

    public function _getFHIRVersion(): FHIRVersion
    {
        return $this->_fhirVersion;
    }
}
