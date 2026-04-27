<?php declare(strict_types=1);

namespace Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRTestScript;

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
 *
 * FHIR Copyright Notice:
 *
 *  * #%L
 *  * org.hl7.fhir.r5
 *  * %%
 *  * Copyright (C) 2014 - 2019 Health Level 7
 *  * %%
 *  * Licensed under the Apache License, Version 2.0 (the "License");
 *  * you may not use this file except in compliance with the License.
 *  * You may obtain a copy of the License at
 *  *
 *  *      http://www.apache.org/licenses/LICENSE-2.0
 *  *
 *  * Unless required by applicable law or agreed to in writing, software
 *  * distributed under the License is distributed on an "AS IS" BASIS,
 *  * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 *  * See the License for the specific language governing permissions and
 *  * limitations under the License.
 *  * #L%
 *  
 * 
 * 
 *   Copyright (c) 2011+, HL7, Inc.
 *   All rights reserved.
 * 
 *   Redistribution and use in source and binary forms, with or without modification,
 *   are permitted provided that the following conditions are met:
 * 
 *    * Redistributions of source code must retain the above copyright notice, this
 *      list of conditions and the following disclaimer.
 *    * Redistributions in binary form must reproduce the above copyright notice,
 *      this list of conditions and the following disclaimer in the documentation
 *      and/or other materials provided with the distribution.
 *    * Neither the name of HL7 nor the names of its contributors may be used to
 *      endorse or promote products derived from this software without specific
 *      prior written permission.
 * 
 *   THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS" AND
 *   ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE IMPLIED
 *   WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE ARE DISCLAIMED.
 *   IN NO EVENT SHALL THE COPYRIGHT HOLDER OR CONTRIBUTORS BE LIABLE FOR ANY DIRECT,
 *   INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING, BUT
 *   NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES; LOSS OF USE, DATA, OR
 *   PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON ANY THEORY OF LIABILITY,
 *   WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT (INCLUDING NEGLIGENCE OR OTHERWISE)
 *   ARISING IN ANY WAY OUT OF THE USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE
 *   POSSIBILITY OF SUCH DAMAGE.
 * 
 * 
 *   Generated on Sun, Mar 26, 2023 15:21+1100 for FHIR v5.0.0
 * 
 *   Note: the schemas & schematrons do not contain all of the rules about what makes resources
 *   valid. Implementers will still need to be familiar with the content of the specification and with
 *   any profiles that apply to the resources in order to make a conformant implementation.
 * 
 */
use Romeldev\Fhir\Encoding\JSONSerializationOptionsTrait;
use Romeldev\Fhir\Encoding\SerializeConfig;
use Romeldev\Fhir\Encoding\UnserializeConfig;
use Romeldev\Fhir\Encoding\ValueXMLLocationEnum;
use Romeldev\Fhir\Encoding\XMLSerializationOptionsTrait;
use Romeldev\Fhir\Encoding\XMLWriter;
use Romeldev\Fhir\Types\ElementTypeInterface;
use Romeldev\Fhir\Validation\TypeValidationsTrait;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCanonical;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri;
use Romeldev\Fhir\Versions\R5\Types\FHIRCanonicalPrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRStringPrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive;
use Romeldev\Fhir\Versions\R5\VersionConstants;

/**
 * A structured set of tests against a FHIR server or client implementation to
 * determine compliance against the FHIR specification.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class FHIRTestScriptRequirement extends FHIRBackboneElement
{
    use TypeValidationsTrait,
        JSONSerializationOptionsTrait,
        XMLSerializationOptionsTrait;

    // name of FHIR type this class describes
    public const FHIR_TYPE_NAME = VersionConstants::TYPE_NAME_TEST_SCRIPT_DOT_REQUIREMENT;

    /* class_default.php:56 */
    public const FIELD_LINK_URI = 'linkUri';
    public const FIELD_LINK_URI_EXT = '_linkUri';
    public const FIELD_LINK_CANONICAL = 'linkCanonical';
    public const FIELD_LINK_CANONICAL_EXT = '_linkCanonical';

    /* class_default.php:75 */
    private const _FHIR_VALIDATION_RULES = [
    ];

    /* class_default.php:96 */
    private array $_valueXMLLocations = [
        self::FIELD_LINK_URI => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
        self::FIELD_LINK_CANONICAL => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
    ];

    /* class_default.php:112 */
    /**
     * String of characters used to identify a name or a resource
     * see http://en.wikipedia.org/wiki/Uniform_resource_identifier
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Link or reference providing traceability to the testing requirement for this
     * test. (choose any one of link*, but only one)
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri 
     */
    protected FHIRUri $linkUri;
    /**
     * A URI that is a reference to a canonical URL on a FHIR resource
     * see [Canonical References](references.html#canonical)
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * Link or reference providing traceability to the testing requirement for this
     * test. (choose any one of link*, but only one)
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCanonical 
     */
    protected FHIRCanonical $linkCanonical;

    /* constructor.php:61 */
    /**
     * FHIRTestScriptRequirement Constructor
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $extension
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRStringPrimitive $id
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $modifierExtension
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri $linkUri
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCanonicalPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCanonical $linkCanonical
     * @param null|string[] $fhirComments
     */
    public function __construct(?iterable $extension = null,
                                $id = null,
                                ?iterable $modifierExtension = null,
                                $linkUri = null,
                                $linkCanonical = null,
                                ?iterable $fhirComments = null)
    {
        parent::__construct($extension,
                            $id,
                            $modifierExtension,
                            $fhirComments);
        if (null !== $linkUri) {
            $this->setLinkUri($linkUri);
        }
        if (null !== $linkCanonical) {
            $this->setLinkCanonical($linkCanonical);
        }
    }

    /* class_default.php:145 */
    public function _getFHIRTypeName(): string
    {
        return self::FHIR_TYPE_NAME;
    }

    /* class_default.php:174 */
    /**
     * String of characters used to identify a name or a resource
     * see http://en.wikipedia.org/wiki/Uniform_resource_identifier
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Link or reference providing traceability to the testing requirement for this
     * test. (choose any one of link*, but only one)
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri
     */
    public function getLinkUri(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri
    {
        return $this->linkUri ?? null;
    }

    /**
     * String of characters used to identify a name or a resource
     * see http://en.wikipedia.org/wiki/Uniform_resource_identifier
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Link or reference providing traceability to the testing requirement for this
     * test. (choose any one of link*, but only one)
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri $linkUri
     * @return static
     */
    public function setLinkUri($linkUri): self
    {
        if (null === $linkUri) {
            unset($this->linkUri);
            return $this;
        }
        if (!($linkUri instanceof FHIRUri)) {
            $linkUri = new FHIRUri(null, null, $linkUri);
        }
        $this->linkUri = $linkUri;
        return $this;
    }

    /**
     * A URI that is a reference to a canonical URL on a FHIR resource
     * see [Canonical References](references.html#canonical)
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * Link or reference providing traceability to the testing requirement for this
     * test. (choose any one of link*, but only one)
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCanonical
     */
    public function getLinkCanonical(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCanonical
    {
        return $this->linkCanonical ?? null;
    }

    /**
     * A URI that is a reference to a canonical URL on a FHIR resource
     * see [Canonical References](references.html#canonical)
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * Link or reference providing traceability to the testing requirement for this
     * test. (choose any one of link*, but only one)
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCanonicalPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCanonical $linkCanonical
     * @return static
     */
    public function setLinkCanonical($linkCanonical): self
    {
        if (null === $linkCanonical) {
            unset($this->linkCanonical);
            return $this;
        }
        if (!($linkCanonical instanceof FHIRCanonical)) {
            $linkCanonical = new FHIRCanonical(null, null, $linkCanonical);
        }
        $this->linkCanonical = $linkCanonical;
        return $this;
    }

    /* class_default.php:201 */
    /**
     * @param \SimpleXMLElement $element
     * @param \Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRTestScript\FHIRTestScriptRequirement $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRTestScript\FHIRTestScriptRequirement
     * @throws \Exception
     */
    public static function xmlUnserialize(\SimpleXMLElement $element,
                                          UnserializeConfig $config,
                                          ?\Romeldev\Fhir\Types\ElementTypeInterface $type = null): self
    {
        if (null === $type) {
            $type = new static();
        } else if (!($type instanceof FHIRTestScriptRequirement)) {
            throw new \RuntimeException(sprintf(
                '%s::xmlUnserialize - $type must be instance of \\%s or null, %s seen.',
                ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                static::class,
                get_class($type)
            ));
        }
        foreach ($element->children() as $ce) {
            $cen = $ce->getName();
            if (self::FIELD_EXTENSION === $cen) {
                $type->addExtension(FHIRExtension::xmlUnserialize($ce, $config));
            } else if (self::FIELD_ID === $cen) {
                $va = $ce->attributes()[FHIRStringPrimitive::FIELD_VALUE] ?? null;
                if (null !== $va) {
                    $type->setId((string)$va);
                    $type->_setXMLFieldValueLocation(self::FIELD_ID, ValueXMLLocationEnum::ELEMENT_ATTRIBUTE);
                } else {
                    $type->setId((string)$ce);
                    $type->_setXMLFieldValueLocation(self::FIELD_ID, ValueXMLLocationEnum::ELEMENT_VALUE);
                }
            } else if (self::FIELD_MODIFIER_EXTENSION === $cen) {
                $type->addModifierExtension(FHIRExtension::xmlUnserialize($ce, $config));
            } else if (self::FIELD_LINK_URI === $cen) {
                $type->setLinkUri(FHIRUri::xmlUnserialize($ce, $config));
            } else if (self::FIELD_LINK_CANONICAL === $cen) {
                $type->setLinkCanonical(FHIRCanonical::xmlUnserialize($ce, $config));
            }
        }
        $attributes = $element->attributes();
        if (isset($attributes[self::FIELD_ID])) {
            $type->setId((string)$attributes[self::FIELD_ID]);
            $type->_setXMLFieldValueLocation(self::FIELD_ID, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_LINK_URI])) {
            if (isset($type->linkUri)) {
                $type->linkUri->setValue((string)$attributes[self::FIELD_LINK_URI]);
            } else {
                $type->setLinkUri((string)$attributes[self::FIELD_LINK_URI]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_LINK_URI, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_LINK_CANONICAL])) {
            if (isset($type->linkCanonical)) {
                $type->linkCanonical->setValue((string)$attributes[self::FIELD_LINK_CANONICAL]);
            } else {
                $type->setLinkCanonical((string)$attributes[self::FIELD_LINK_CANONICAL]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_LINK_CANONICAL, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        return $type;
    }

    /**
     * @param \Romeldev\Fhir\Encoding\XMLWriter $xw
     * @param \Romeldev\Fhir\Encoding\SerializeConfig $config
     */
    public function xmlSerialize(XMLWriter $xw,
                                 SerializeConfig $config): void
    {
        if (isset($this->linkUri) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_LINK_URI]) {
            $xw->writeAttribute(self::FIELD_LINK_URI, $this->linkUri->_getValueAsString());
        }
        if (isset($this->linkCanonical) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_LINK_CANONICAL]) {
            $xw->writeAttribute(self::FIELD_LINK_CANONICAL, $this->linkCanonical->_getValueAsString());
        }
        parent::xmlSerialize($xw, $config);
        if (isset($this->linkUri)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_LINK_URI]
                || $this->linkUri->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_LINK_URI);
            $this->linkUri->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_LINK_URI]);
            $xw->endElement();
        }
        if (isset($this->linkCanonical)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_LINK_CANONICAL]
                || $this->linkCanonical->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_LINK_CANONICAL);
            $this->linkCanonical->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_LINK_CANONICAL]);
            $xw->endElement();
        }
    }

    /**
     * @param \stdClass $decoded
     * @param \Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRTestScript\FHIRTestScriptRequirement $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRTestScript\FHIRTestScriptRequirement
     * @throws \Exception
     */
    public static function jsonUnserialize(\stdClass $decoded,
                                           UnserializeConfig $config,
                                           ?\Romeldev\Fhir\Types\ElementTypeInterface $type = null): self
    {
        if (null === $type) {
            if (isset($decoded->resourceType) && $decoded->resourceType !== static::FHIR_TYPE_NAME) {
                throw new \DomainException(sprintf(
                    '%s::jsonUnserialize - Cannot unmarshal data for resource type "%s" into this type.',
                    ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                    $decoded->resourceType,
                ));
            }
            $type = new static();
        } else if (!($type instanceof FHIRTestScriptRequirement)) {
            throw new \RuntimeException(sprintf(
                '%s::jsonUnserialize - $type must be instance of \\%s or null, %s seen.',
                ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                static::class,
                get_class($type)
            ));
        }
        parent::jsonUnserialize($decoded, $config, $type); 
        if (isset($decoded->linkUri)
            || isset($decoded->_linkUri)
            || property_exists($decoded, self::FIELD_LINK_URI)
            || property_exists($decoded, self::FIELD_LINK_URI_EXT)) {
            $v = $decoded->_linkUri ?? new \stdClass();
            $v->value = $decoded->linkUri ?? null;
            $type->setLinkUri(FHIRUri::jsonUnserialize($v, $config));
        }
        if (isset($decoded->linkCanonical)
            || isset($decoded->_linkCanonical)
            || property_exists($decoded, self::FIELD_LINK_CANONICAL)
            || property_exists($decoded, self::FIELD_LINK_CANONICAL_EXT)) {
            $v = $decoded->_linkCanonical ?? new \stdClass();
            $v->value = $decoded->linkCanonical ?? null;
            $type->setLinkCanonical(FHIRCanonical::jsonUnserialize($v, $config));
        }
        return $type;
    }

    /**
     * @return \stdClass
     */
    public function jsonSerialize()
    {
        $out = parent::jsonSerialize();
        if (isset($this->linkUri)) {
            if (null !== ($val = $this->linkUri->getValue())) {
                $out->linkUri = $val;
            }
            if ($this->linkUri->_nonValueFieldDefined()) {
                $ext = $this->linkUri->jsonSerialize();
                unset($ext->value);
                $out->_linkUri = $ext;
            }
        }
        if (isset($this->linkCanonical)) {
            if (null !== ($val = $this->linkCanonical->getValue())) {
                $out->linkCanonical = $val;
            }
            if ($this->linkCanonical->_nonValueFieldDefined()) {
                $ext = $this->linkCanonical->jsonSerialize();
                unset($ext->value);
                $out->_linkCanonical = $ext;
            }
        }
        return $out;
    }
}