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

use Romeldev\Fhir\Encoding\JSONSerializationOptionsTrait;
use Romeldev\Fhir\Encoding\SerializeConfig;
use Romeldev\Fhir\Encoding\UnserializeConfig;
use Romeldev\Fhir\Encoding\XMLSerializationOptionsTrait;
use Romeldev\Fhir\Encoding\XMLWriter;
use Romeldev\Fhir\Types\CommentContainerInterface;
use Romeldev\Fhir\Types\CommentContainerTrait;
use Romeldev\Fhir\Types\ResourceIDTypeInterface;
use Romeldev\Fhir\Types\ResourceTypeInterface;
use Romeldev\Fhir\Types\SourceXMLNamespaceTrait;
use Romeldev\Fhir\Validation\TypeValidationsTrait;

class MockResourceType extends AbstractMockType implements ResourceTypeInterface, CommentContainerInterface, \Iterator

{
    use TypeValidationsTrait,
        JSONSerializationOptionsTrait,
        XMLSerializationOptionsTrait,
        CommentContainerTrait,
        SourceXMLNamespaceTrait,
        MockTypeFieldsTrait;

    private const _FHIR_VALIDATION_RULES = [];

    private array $_valueXMLLocations = [];

    /**
     * @param null|string|\Tests\Romeldev\Fhir\Mock\MockStringPrimitiveType|\Tests\Romeldev\Fhir\Mock\MockResourceIDType $id
     */
    public function __construct(string $name,
                                $id = null,
                                array $fields = [],
                                array $validationRuleMap = [],
                                array $fhirComments = [],
                                string $versionName = self::DEFAULT_MOCK_VERSION_NAME,
                                string $semanticVersion = self::DEFAULT_MOCK_SEMANTIC_VERSION)
    {
        parent::__construct($name, $versionName, $semanticVersion);

        $this->_setFHIRComments($fhirComments);

        $fields['id'] = [
            'class' => MockResourceIDType::class,
            'value' => (function () use ($id) {
                switch (true) {
                    case $id instanceof MockResourceIDType:
                        return $id;
                    default:
                        return new MockResourceIDType($id ?? uniqid());
                }
            })(),
        ];

        foreach($validationRuleMap as $field => $rules) {
            $this->_setFieldValidationRules($field, $rules);
        }

        $this->_processFields($fields);
    }

    public function getId(): ?\Romeldev\Fhir\Types\ResourceIDTypeInterface
    {
        return $this->_doGet('id');
    }

    /**
     * @param \SimpleXMLElement|string $element
     */
    public static function xmlUnserialize($element,
                                          ?\Romeldev\Fhir\Encoding\UnserializeConfig $config = null,
                                          ?\Romeldev\Fhir\Types\ResourceTypeInterface $type = null): ResourceTypeInterface
    {
        throw new \BadMethodCallException('xmlUnserialize not yet implemented');
    }

    public function xmlSerialize(?\Romeldev\Fhir\Encoding\XMLWriter $xw = null,
                                 ?\Romeldev\Fhir\Encoding\SerializeConfig $config = null): XMLWriter
    {
        if (null === $config) {
            $config = new SerializeConfig();
        }
        if (null === $xw) {
            $xw = new XMLWriter($config);
        }
        if (!$xw->isOpen()) {
            $xw->openMemory();
        }
        if (!$xw->isDocStarted()) {
            $docStarted = true;
            $xw->startDocument();
        }
        if (!$xw->isRootOpen()) {
            $rootOpened = true;
            $xw->openRootNode($this->_name, $this->_getSourceXMLNS());
        }

        $this->_xmlSerialize($xw, $config);

        if ($rootOpened ?? false) {
            $xw->endElement();
        }
        if ($docStarted ?? false) {
            $xw->endDocument();
        }
        return $xw;
    }

    /**
     * @param string|\stdClass $decoded
     */
    public static function jsonUnserialize($decoded,
                                           ?\Romeldev\Fhir\Encoding\UnserializeConfig $config = null,
                                           ?\Romeldev\Fhir\Types\ResourceTypeInterface $type = null): ResourceTypeInterface
    {
        $fields = self::_buildFieldsFromJSON($decoded);
        return new static($decoded->resourceType, $fields['id']['value'], $fields);
    }

    public function __toString(): string
    {
        return $this->_name;
    }
}
