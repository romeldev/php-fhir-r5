<?php declare(strict_types=1);

namespace Tests\Romeldev\Fhir;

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

abstract class TestAutoloader
{
    private const _CLASS_MAP = [
        // core types
        'Tests\Romeldev\Fhir\Versions\MockVersionTest' => __DIR__ . '/Versions/MockVersionTest.php',
        'Tests\Romeldev\Fhir\Versions\VersionConfigTest' => __DIR__ . '/Versions/VersionConfigTest.php',
        'Tests\Romeldev\Fhir\TestAutoloader' => __DIR__ . '/TestAutoloader.php',
        'Tests\Romeldev\Fhir\Validation\TypeValidationsTraitTest' => __DIR__ . '/Validation/TypeValidationsTraitTest.php',
        'Tests\Romeldev\Fhir\Validation\Rules\ValueMaxLengthRuleTest' => __DIR__ . '/Validation/Rules/ValueMaxLengthRuleTest.php',
        'Tests\Romeldev\Fhir\Validation\Rules\ValueMinLengthRuleTest' => __DIR__ . '/Validation/Rules/ValueMinLengthRuleTest.php',
        'Tests\Romeldev\Fhir\Validation\Rules\MaxOccursRuleTest' => __DIR__ . '/Validation/Rules/MaxOccursRuleTest.php',
        'Tests\Romeldev\Fhir\Validation\Rules\ValuePatternMatchRuleTest' => __DIR__ . '/Validation/Rules/ValuePatternMatchRuleTest.php',
        'Tests\Romeldev\Fhir\Validation\Rules\MinOccursRuleTest' => __DIR__ . '/Validation/Rules/MinOccursRuleTest.php',
        'Tests\Romeldev\Fhir\Validation\Rules\ValueOnOfRuleTest' => __DIR__ . '/Validation/Rules/ValueOnOfRuleTest.php',
        'Tests\Romeldev\Fhir\Validation\ValidatorTest' => __DIR__ . '/Validation/ValidatorTest.php',
        'Tests\Romeldev\Fhir\Client\ConfigTest' => __DIR__ . '/Client/ConfigTest.php',
        'Tests\Romeldev\Fhir\Client\ClientTest' => __DIR__ . '/Client/ClientTest.php',
        'Tests\Romeldev\Fhir\Mock\MockTypeFieldsTrait' => __DIR__ . '/Mock/MockTypeFieldsTrait.php',
        'Tests\Romeldev\Fhir\Mock\MockVersion' => __DIR__ . '/Mock/MockVersion.php',
        'Tests\Romeldev\Fhir\Mock\MockResourceType' => __DIR__ . '/Mock/MockResourceType.php',
        'Tests\Romeldev\Fhir\Mock\MockPrimitiveContainerType' => __DIR__ . '/Mock/MockPrimitiveContainerType.php',
        'Tests\Romeldev\Fhir\Mock\MockElementType' => __DIR__ . '/Mock/MockElementType.php',
        'Tests\Romeldev\Fhir\Mock\AbstractMockType' => __DIR__ . '/Mock/AbstractMockType.php',
        'Tests\Romeldev\Fhir\Mock\MockJSONFieldExtractorTrait' => __DIR__ . '/Mock/MockJSONFieldExtractorTrait.php',
        'Tests\Romeldev\Fhir\Mock\MockResourceIDType' => __DIR__ . '/Mock/MockResourceIDType.php',
        'Tests\Romeldev\Fhir\Mock\MockStringPrimitiveType' => __DIR__ . '/Mock/MockStringPrimitiveType.php',
        'Tests\Romeldev\Fhir\Mock\MockVersionTypeMap' => __DIR__ . '/Mock/MockVersionTypeMap.php',
        'Tests\Romeldev\Fhir\Mock\MockVersionConfig' => __DIR__ . '/Mock/MockVersionConfig.php',
        'Tests\Romeldev\Fhir\Encoding\SerializeConfigTest' => __DIR__ . '/Encoding/SerializeConfigTest.php',
        'Tests\Romeldev\Fhir\Encoding\UnserializeConfigTest' => __DIR__ . '/Encoding/UnserializeConfigTest.php',
        'Tests\Romeldev\Fhir\Encoding\XMLWriterTest' => __DIR__ . '/Encoding/XMLWriterTest.php',
        'Tests\Romeldev\Fhir\Encoding\ResourceParserTest' => __DIR__ . '/Encoding/ResourceParserTest.php',
    ];

    private static bool $_registered = false;

    public static function register(): bool
    {
        if (!self::$_registered) {
            self::$_registered = spl_autoload_register(__CLASS__ . '::loadClass');
        }
        return self::$_registered;
    }

    public static function unregister(): bool
    {
        if (self::$_registered) {
            if (spl_autoload_unregister(__CLASS__ . '::loadClass')) {
                self::$_registered = false;
                return true;
            }
        }
        return false;
    }

    public static function loadClass(string $class): ?bool
    {
        if (isset(self::_CLASS_MAP[$class])) {
            return (bool)require self::_CLASS_MAP[$class];
        }
        return null;
    }
}

TestAutoloader::register();
