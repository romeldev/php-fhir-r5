<?php declare(strict_types=1);

namespace Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer;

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
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger;
use Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRStringPrimitive;
use Romeldev\Fhir\Versions\R5\VersionConstants;

/**
 * Properties of a substance specific to it being a polymer.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class FHIRSubstancePolymerDegreeOfPolymerisation extends FHIRBackboneElement
{
    use TypeValidationsTrait,
        JSONSerializationOptionsTrait,
        XMLSerializationOptionsTrait;

    // name of FHIR type this class describes
    public const FHIR_TYPE_NAME = VersionConstants::TYPE_NAME_SUBSTANCE_POLYMER_DOT_DEGREE_OF_POLYMERISATION;

    /* class_default.php:56 */
    public const FIELD_TYPE = 'type';
    public const FIELD_AVERAGE = 'average';
    public const FIELD_AVERAGE_EXT = '_average';
    public const FIELD_LOW = 'low';
    public const FIELD_LOW_EXT = '_low';
    public const FIELD_HIGH = 'high';
    public const FIELD_HIGH_EXT = '_high';

    /* class_default.php:75 */
    private const _FHIR_VALIDATION_RULES = [
    ];

    /* class_default.php:96 */
    private array $_valueXMLLocations = [
        self::FIELD_AVERAGE => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
        self::FIELD_LOW => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
        self::FIELD_HIGH => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
    ];

    /* class_default.php:112 */
    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The type of the degree of polymerisation shall be described, e.g. SRU/Polymer
     * Ratio.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept 
     */
    protected FHIRCodeableConcept $type;
    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * An average amount of polymerisation.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger 
     */
    protected FHIRInteger $average;
    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * A low expected limit of the amount.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger 
     */
    protected FHIRInteger $low;
    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * A high expected limit of the amount.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger 
     */
    protected FHIRInteger $high;

    /* constructor.php:61 */
    /**
     * FHIRSubstancePolymerDegreeOfPolymerisation Constructor
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $extension
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRStringPrimitive $id
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $modifierExtension
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $type
     * @param null|string|float|\Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger $average
     * @param null|string|float|\Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger $low
     * @param null|string|float|\Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger $high
     * @param null|string[] $fhirComments
     */
    public function __construct(?iterable $extension = null,
                                $id = null,
                                ?iterable $modifierExtension = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $type = null,
                                $average = null,
                                $low = null,
                                $high = null,
                                ?iterable $fhirComments = null)
    {
        parent::__construct($extension,
                            $id,
                            $modifierExtension,
                            $fhirComments);
        if (null !== $type) {
            $this->setType($type);
        }
        if (null !== $average) {
            $this->setAverage($average);
        }
        if (null !== $low) {
            $this->setLow($low);
        }
        if (null !== $high) {
            $this->setHigh($high);
        }
    }

    /* class_default.php:145 */
    public function _getFHIRTypeName(): string
    {
        return self::FHIR_TYPE_NAME;
    }

    /* class_default.php:174 */
    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The type of the degree of polymerisation shall be described, e.g. SRU/Polymer
     * Ratio.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept
     */
    public function getType(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept
    {
        return $this->type ?? null;
    }

    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The type of the degree of polymerisation shall be described, e.g. SRU/Polymer
     * Ratio.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $type
     * @return static
     */
    public function setType(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $type): self
    {
        if (null === $type) {
            unset($this->type);
            return $this;
        }
        $this->type = $type;
        return $this;
    }

    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * An average amount of polymerisation.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger
     */
    public function getAverage(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger
    {
        return $this->average ?? null;
    }

    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * An average amount of polymerisation.
     *
     * @param null|string|float|\Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger $average
     * @return static
     */
    public function setAverage($average): self
    {
        if (null === $average) {
            unset($this->average);
            return $this;
        }
        if (!($average instanceof FHIRInteger)) {
            $average = new FHIRInteger(null, null, $average);
        }
        $this->average = $average;
        return $this;
    }

    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * A low expected limit of the amount.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger
     */
    public function getLow(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger
    {
        return $this->low ?? null;
    }

    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * A low expected limit of the amount.
     *
     * @param null|string|float|\Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger $low
     * @return static
     */
    public function setLow($low): self
    {
        if (null === $low) {
            unset($this->low);
            return $this;
        }
        if (!($low instanceof FHIRInteger)) {
            $low = new FHIRInteger(null, null, $low);
        }
        $this->low = $low;
        return $this;
    }

    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * A high expected limit of the amount.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger
     */
    public function getHigh(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger
    {
        return $this->high ?? null;
    }

    /**
     * A whole number
     * 32 bit number; for values larger than this, use decimal
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * A high expected limit of the amount.
     *
     * @param null|string|float|\Romeldev\Fhir\Versions\R5\Types\FHIRIntegerPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRInteger $high
     * @return static
     */
    public function setHigh($high): self
    {
        if (null === $high) {
            unset($this->high);
            return $this;
        }
        if (!($high instanceof FHIRInteger)) {
            $high = new FHIRInteger(null, null, $high);
        }
        $this->high = $high;
        return $this;
    }

    /* class_default.php:201 */
    /**
     * @param \SimpleXMLElement $element
     * @param \Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerDegreeOfPolymerisation $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerDegreeOfPolymerisation
     * @throws \Exception
     */
    public static function xmlUnserialize(\SimpleXMLElement $element,
                                          UnserializeConfig $config,
                                          ?\Romeldev\Fhir\Types\ElementTypeInterface $type = null): self
    {
        if (null === $type) {
            $type = new static();
        } else if (!($type instanceof FHIRSubstancePolymerDegreeOfPolymerisation)) {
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
            } else if (self::FIELD_TYPE === $cen) {
                $type->setType(FHIRCodeableConcept::xmlUnserialize($ce, $config));
            } else if (self::FIELD_AVERAGE === $cen) {
                $type->setAverage(FHIRInteger::xmlUnserialize($ce, $config));
            } else if (self::FIELD_LOW === $cen) {
                $type->setLow(FHIRInteger::xmlUnserialize($ce, $config));
            } else if (self::FIELD_HIGH === $cen) {
                $type->setHigh(FHIRInteger::xmlUnserialize($ce, $config));
            }
        }
        $attributes = $element->attributes();
        if (isset($attributes[self::FIELD_ID])) {
            $type->setId((string)$attributes[self::FIELD_ID]);
            $type->_setXMLFieldValueLocation(self::FIELD_ID, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_AVERAGE])) {
            if (isset($type->average)) {
                $type->average->setValue((string)$attributes[self::FIELD_AVERAGE]);
            } else {
                $type->setAverage((string)$attributes[self::FIELD_AVERAGE]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_AVERAGE, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_LOW])) {
            if (isset($type->low)) {
                $type->low->setValue((string)$attributes[self::FIELD_LOW]);
            } else {
                $type->setLow((string)$attributes[self::FIELD_LOW]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_LOW, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_HIGH])) {
            if (isset($type->high)) {
                $type->high->setValue((string)$attributes[self::FIELD_HIGH]);
            } else {
                $type->setHigh((string)$attributes[self::FIELD_HIGH]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_HIGH, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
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
        if (isset($this->average) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_AVERAGE]) {
            $xw->writeAttribute(self::FIELD_AVERAGE, $this->average->_getValueAsString());
        }
        if (isset($this->low) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_LOW]) {
            $xw->writeAttribute(self::FIELD_LOW, $this->low->_getValueAsString());
        }
        if (isset($this->high) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_HIGH]) {
            $xw->writeAttribute(self::FIELD_HIGH, $this->high->_getValueAsString());
        }
        parent::xmlSerialize($xw, $config);
        if (isset($this->type)) {
            $xw->startElement(self::FIELD_TYPE);
            $this->type->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->average)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_AVERAGE]
                || $this->average->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_AVERAGE);
            $this->average->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_AVERAGE]);
            $xw->endElement();
        }
        if (isset($this->low)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_LOW]
                || $this->low->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_LOW);
            $this->low->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_LOW]);
            $xw->endElement();
        }
        if (isset($this->high)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_HIGH]
                || $this->high->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_HIGH);
            $this->high->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_HIGH]);
            $xw->endElement();
        }
    }

    /**
     * @param \stdClass $decoded
     * @param \Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerDegreeOfPolymerisation $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerDegreeOfPolymerisation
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
        } else if (!($type instanceof FHIRSubstancePolymerDegreeOfPolymerisation)) {
            throw new \RuntimeException(sprintf(
                '%s::jsonUnserialize - $type must be instance of \\%s or null, %s seen.',
                ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                static::class,
                get_class($type)
            ));
        }
        parent::jsonUnserialize($decoded, $config, $type); 
        if (isset($decoded->type) || property_exists($decoded, self::FIELD_TYPE)) {
            if (is_array($decoded->type)) {
                $type->setType(FHIRCodeableConcept::jsonUnserialize(reset($decoded->type), $config));
            } else {
                $type->setType(FHIRCodeableConcept::jsonUnserialize($decoded->type, $config));
            }
        }
        if (isset($decoded->average)
            || isset($decoded->_average)
            || property_exists($decoded, self::FIELD_AVERAGE)
            || property_exists($decoded, self::FIELD_AVERAGE_EXT)) {
            $v = $decoded->_average ?? new \stdClass();
            $v->value = $decoded->average ?? null;
            $type->setAverage(FHIRInteger::jsonUnserialize($v, $config));
        }
        if (isset($decoded->low)
            || isset($decoded->_low)
            || property_exists($decoded, self::FIELD_LOW)
            || property_exists($decoded, self::FIELD_LOW_EXT)) {
            $v = $decoded->_low ?? new \stdClass();
            $v->value = $decoded->low ?? null;
            $type->setLow(FHIRInteger::jsonUnserialize($v, $config));
        }
        if (isset($decoded->high)
            || isset($decoded->_high)
            || property_exists($decoded, self::FIELD_HIGH)
            || property_exists($decoded, self::FIELD_HIGH_EXT)) {
            $v = $decoded->_high ?? new \stdClass();
            $v->value = $decoded->high ?? null;
            $type->setHigh(FHIRInteger::jsonUnserialize($v, $config));
        }
        return $type;
    }

    /**
     * @return \stdClass
     */
    public function jsonSerialize()
    {
        $out = parent::jsonSerialize();
        if (isset($this->type)) {
            $out->type = $this->type;
        }
        if (isset($this->average)) {
            if (null !== ($val = $this->average->getValue())) {
                $out->average = $val;
            }
            if ($this->average->_nonValueFieldDefined()) {
                $ext = $this->average->jsonSerialize();
                unset($ext->value);
                $out->_average = $ext;
            }
        }
        if (isset($this->low)) {
            if (null !== ($val = $this->low->getValue())) {
                $out->low = $val;
            }
            if ($this->low->_nonValueFieldDefined()) {
                $ext = $this->low->jsonSerialize();
                unset($ext->value);
                $out->_low = $ext;
            }
        }
        if (isset($this->high)) {
            if (null !== ($val = $this->high->getValue())) {
                $out->high = $val;
            }
            if ($this->high->_nonValueFieldDefined()) {
                $ext = $this->high->jsonSerialize();
                unset($ext->value);
                $out->_high = $ext;
            }
        }
        return $out;
    }
}