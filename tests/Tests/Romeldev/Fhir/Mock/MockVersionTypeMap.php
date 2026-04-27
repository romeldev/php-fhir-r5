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

use Romeldev\Fhir\Types\TypeInterface;
use Romeldev\Fhir\Versions\VersionTypeMapInterface;

class MockVersionTypeMap implements VersionTypeMapInterface
{
    public static function getMap(): array
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function getContainableTypes(): array
    {
        throw new \BadMethodCallException('Not implemented');
    }

    /**
     * @param string|\stdClass|\SimpleXMLElement $input
     */
    public static function getTypeClassname($input): ?string
    {
        switch (true) {
            case is_string($input):
                return MockResourceType::class;
            case $input instanceof \stdClass && isset($input->resourceType):
                return MockResourceType::class;
            default:
                throw new \BadMethodCallException('Not implemented');
        }
    }

    /**
     * @param string|\stdClass|\SimpleXMLElement $input
     */
    public static function getContainedTypeClassname($input): ?string
    {
        throw new \BadMethodCallException('Not implemented');
    }

    /**
     * @param string|\stdClass|\SimpleXMLElement|\Romeldev\Fhir\Types\TypeInterface $input
     */
    public static function isContainableType($input): bool
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function mustGetContainedTypeClassnameFromXML(\SimpleXMLElement $node): string
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function mustGetContainedTypeClassnameFromJSON(\stdClass $decoded): string
    {
        throw new \BadMethodCallException('Not implemented');
    }
}
