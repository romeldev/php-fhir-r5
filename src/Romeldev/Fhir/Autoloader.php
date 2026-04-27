<?php declare(strict_types=1);

namespace Romeldev\Fhir;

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

abstract class Autoloader
{
    private const _ROOT_NAMESPACE = 'Romeldev\Fhir\\';

    private const _VERSION_AUTOLOADER_MAP = [
        0 => [
            'Romeldev\Fhir\Versions\R5\\',
            'Romeldev\Fhir\Versions\R5\Autoloader',
            __DIR__ . '/Versions/R5/Autoloader.php',
        ],
    ];

    private const _CORE_CLASS_MAP = [
        // core types
        'Romeldev\Fhir\Versions\VersionInterface' => __DIR__ . '/Versions/VersionInterface.php',
        'Romeldev\Fhir\Versions\VersionTypeMapInterface' => __DIR__ . '/Versions/VersionTypeMapInterface.php',
        'Romeldev\Fhir\Versions\VersionConfig' => __DIR__ . '/Versions/VersionConfig.php',
        'Romeldev\Fhir\Versions\VersionConfigInterface' => __DIR__ . '/Versions/VersionConfigInterface.php',
        'Romeldev\Fhir\Validation\RuleInterface' => __DIR__ . '/Validation/RuleInterface.php',
        'Romeldev\Fhir\Validation\Validator' => __DIR__ . '/Validation/Validator.php',
        'Romeldev\Fhir\Validation\Rules\ValueMinLengthRule' => __DIR__ . '/Validation/Rules/ValueMinLengthRule.php',
        'Romeldev\Fhir\Validation\Rules\ValuePatternMatchRule' => __DIR__ . '/Validation/Rules/ValuePatternMatchRule.php',
        'Romeldev\Fhir\Validation\Rules\ValueOneOfRule' => __DIR__ . '/Validation/Rules/ValueOneOfRule.php',
        'Romeldev\Fhir\Validation\Rules\ValueMaxLengthRule' => __DIR__ . '/Validation/Rules/ValueMaxLengthRule.php',
        'Romeldev\Fhir\Validation\Rules\MaxOccursRule' => __DIR__ . '/Validation/Rules/MaxOccursRule.php',
        'Romeldev\Fhir\Validation\Rules\MinOccursRule' => __DIR__ . '/Validation/Rules/MinOccursRule.php',
        'Romeldev\Fhir\Validation\TypeValidationsTrait' => __DIR__ . '/Validation/TypeValidationsTrait.php',
        'Romeldev\Fhir\Client\Request' => __DIR__ . '/Client/Request.php',
        'Romeldev\Fhir\Client\UnexpectedResponseCodeException' => __DIR__ . '/Client/UnexpectedResponseCodeException.php',
        'Romeldev\Fhir\Client\Client' => __DIR__ . '/Client/Client.php',
        'Romeldev\Fhir\Client\HTTPMethodEnum' => __DIR__ . '/Client/HTTPMethodEnum.php',
        'Romeldev\Fhir\Client\ClientErrorException' => __DIR__ . '/Client/ClientErrorException.php',
        'Romeldev\Fhir\Client\SortDirectionEnum' => __DIR__ . '/Client/SortDirectionEnum.php',
        'Romeldev\Fhir\Client\ClientInterface' => __DIR__ . '/Client/ClientInterface.php',
        'Romeldev\Fhir\Client\ResponseHeaders' => __DIR__ . '/Client/ResponseHeaders.php',
        'Romeldev\Fhir\Client\Response' => __DIR__ . '/Client/Response.php',
        'Romeldev\Fhir\Client\Config' => __DIR__ . '/Client/Config.php',
        'Romeldev\Fhir\Client\AbstractClientException' => __DIR__ . '/Client/AbstractClientException.php',
        'Romeldev\Fhir\FHIRVersion' => __DIR__ . '/FHIRVersion.php',
        'Romeldev\Fhir\Types\CommentContainerTrait' => __DIR__ . '/Types/CommentContainerTrait.php',
        'Romeldev\Fhir\Types\ValueContainerTypeInterface' => __DIR__ . '/Types/ValueContainerTypeInterface.php',
        'Romeldev\Fhir\Types\TypeInterface' => __DIR__ . '/Types/TypeInterface.php',
        'Romeldev\Fhir\Types\SourceXMLNamespaceTrait' => __DIR__ . '/Types/SourceXMLNamespaceTrait.php',
        'Romeldev\Fhir\Types\ResourceContainerTypeInterface' => __DIR__ . '/Types/ResourceContainerTypeInterface.php',
        'Romeldev\Fhir\Types\ResourceTypeInterface' => __DIR__ . '/Types/ResourceTypeInterface.php',
        'Romeldev\Fhir\Types\CommentContainerInterface' => __DIR__ . '/Types/CommentContainerInterface.php',
        'Romeldev\Fhir\Types\PrimitiveTypeInterface' => __DIR__ . '/Types/PrimitiveTypeInterface.php',
        'Romeldev\Fhir\Types\PrimitiveContainerTypeInterface' => __DIR__ . '/Types/PrimitiveContainerTypeInterface.php',
        'Romeldev\Fhir\Types\ResourceIDTypeInterface' => __DIR__ . '/Types/ResourceIDTypeInterface.php',
        'Romeldev\Fhir\Types\ContainedTypeInterface' => __DIR__ . '/Types/ContainedTypeInterface.php',
        'Romeldev\Fhir\Types\ValueContainerTrait' => __DIR__ . '/Types/ValueContainerTrait.php',
        'Romeldev\Fhir\Types\ElementTypeInterface' => __DIR__ . '/Types/ElementTypeInterface.php',
        'Romeldev\Fhir\Encoding\JSONSerializationOptionsTrait' => __DIR__ . '/Encoding/JSONSerializationOptionsTrait.php',
        'Romeldev\Fhir\Encoding\XMLSerializationOptionsTrait' => __DIR__ . '/Encoding/XMLSerializationOptionsTrait.php',
        'Romeldev\Fhir\Encoding\XMLWriter' => __DIR__ . '/Encoding/XMLWriter.php',
        'Romeldev\Fhir\Encoding\SerializeConfig' => __DIR__ . '/Encoding/SerializeConfig.php',
        'Romeldev\Fhir\Encoding\UnserializeConfig' => __DIR__ . '/Encoding/UnserializeConfig.php',
        'Romeldev\Fhir\Encoding\SerializeFormatEnum' => __DIR__ . '/Encoding/SerializeFormatEnum.php',
        'Romeldev\Fhir\Encoding\ValueXMLLocationEnum' => __DIR__ . '/Encoding/ValueXMLLocationEnum.php',
        'Romeldev\Fhir\Encoding\ResourceParser' => __DIR__ . '/Encoding/ResourceParser.php',
        'Romeldev\Fhir\Constants' => __DIR__ . '/Constants.php',
    ];

    private static bool $_registered = false;

    private static array $_versionRegistered = [
        0 => false,
    ];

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
        if (isset(self::_CORE_CLASS_MAP[$class])) {
            return (bool)require self::_CORE_CLASS_MAP[$class];
        } else if (strncmp($class, self::_ROOT_NAMESPACE, strlen(self::_ROOT_NAMESPACE)) !== 0) {
            return null;
        } else if (strncmp($class, self::_VERSION_AUTOLOADER_MAP[0][0], strlen(self::_VERSION_AUTOLOADER_MAP[0][0])) === 0) {
            if (self::$_versionRegistered[0]) {
                return null;
            }
            require self::_VERSION_AUTOLOADER_MAP[0][2];
            \Romeldev\Fhir\Versions\R5\Autoloader::register();
            self::$_versionRegistered[0] = true;
            if ($class !== self::_VERSION_AUTOLOADER_MAP[0][1]) {
                return \Romeldev\Fhir\Versions\R5\Autoloader::loadClass($class);
            } else {
                return true;
            }
        } else {
            return null;
        }
    }
}

Autoloader::register();
