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
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBoolean;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity;
use Romeldev\Fhir\Versions\R5\Types\FHIRBooleanPrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRStringPrimitive;
use Romeldev\Fhir\Versions\R5\VersionConstants;

/**
 * Properties of a substance specific to it being a polymer.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class FHIRSubstancePolymerStartingMaterial extends FHIRBackboneElement
{
    use TypeValidationsTrait,
        JSONSerializationOptionsTrait,
        XMLSerializationOptionsTrait;

    // name of FHIR type this class describes
    public const FHIR_TYPE_NAME = VersionConstants::TYPE_NAME_SUBSTANCE_POLYMER_DOT_STARTING_MATERIAL;

    /* class_default.php:56 */
    public const FIELD_CODE = 'code';
    public const FIELD_CATEGORY = 'category';
    public const FIELD_IS_DEFINING = 'isDefining';
    public const FIELD_IS_DEFINING_EXT = '_isDefining';
    public const FIELD_AMOUNT = 'amount';

    /* class_default.php:75 */
    private const _FHIR_VALIDATION_RULES = [
    ];

    /* class_default.php:96 */
    private array $_valueXMLLocations = [
        self::FIELD_IS_DEFINING => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
    ];

    /* class_default.php:112 */
    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The type of substance for this starting material.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept 
     */
    protected FHIRCodeableConcept $code;
    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Substance high level category, e.g. chemical substance.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept 
     */
    protected FHIRCodeableConcept $category;
    /**
     * Value of "true" or "false"
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Used to specify whether the attribute described is a defining element for the
     * unique identification of the polymer.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBoolean 
     */
    protected FHIRBoolean $isDefining;
    /**
     * A measured amount (or an amount that can potentially be measured). Note that
     * measured amounts include amounts that are not precisely quantified, including
     * amounts involving arbitrary units and floating currencies.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A percentage.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity 
     */
    protected FHIRQuantity $amount;

    /* constructor.php:61 */
    /**
     * FHIRSubstancePolymerStartingMaterial Constructor
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $extension
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRStringPrimitive $id
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $modifierExtension
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $code
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $category
     * @param null|string|bool|\Romeldev\Fhir\Versions\R5\Types\FHIRBooleanPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBoolean $isDefining
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity $amount
     * @param null|string[] $fhirComments
     */
    public function __construct(?iterable $extension = null,
                                $id = null,
                                ?iterable $modifierExtension = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $code = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $category = null,
                                $isDefining = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity $amount = null,
                                ?iterable $fhirComments = null)
    {
        parent::__construct($extension,
                            $id,
                            $modifierExtension,
                            $fhirComments);
        if (null !== $code) {
            $this->setCode($code);
        }
        if (null !== $category) {
            $this->setCategory($category);
        }
        if (null !== $isDefining) {
            $this->setIsDefining($isDefining);
        }
        if (null !== $amount) {
            $this->setAmount($amount);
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
     * The type of substance for this starting material.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept
     */
    public function getCode(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept
    {
        return $this->code ?? null;
    }

    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The type of substance for this starting material.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $code
     * @return static
     */
    public function setCode(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $code): self
    {
        if (null === $code) {
            unset($this->code);
            return $this;
        }
        $this->code = $code;
        return $this;
    }

    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Substance high level category, e.g. chemical substance.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept
     */
    public function getCategory(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept
    {
        return $this->category ?? null;
    }

    /**
     * A concept that may be defined by a formal reference to a terminology or ontology
     * or may be provided by text.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Substance high level category, e.g. chemical substance.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $category
     * @return static
     */
    public function setCategory(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRCodeableConcept $category): self
    {
        if (null === $category) {
            unset($this->category);
            return $this;
        }
        $this->category = $category;
        return $this;
    }

    /**
     * Value of "true" or "false"
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Used to specify whether the attribute described is a defining element for the
     * unique identification of the polymer.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBoolean
     */
    public function getIsDefining(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBoolean
    {
        return $this->isDefining ?? null;
    }

    /**
     * Value of "true" or "false"
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Used to specify whether the attribute described is a defining element for the
     * unique identification of the polymer.
     *
     * @param null|string|bool|\Romeldev\Fhir\Versions\R5\Types\FHIRBooleanPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBoolean $isDefining
     * @return static
     */
    public function setIsDefining($isDefining): self
    {
        if (null === $isDefining) {
            unset($this->isDefining);
            return $this;
        }
        if (!($isDefining instanceof FHIRBoolean)) {
            $isDefining = new FHIRBoolean(null, null, $isDefining);
        }
        $this->isDefining = $isDefining;
        return $this;
    }

    /**
     * A measured amount (or an amount that can potentially be measured). Note that
     * measured amounts include amounts that are not precisely quantified, including
     * amounts involving arbitrary units and floating currencies.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A percentage.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity
     */
    public function getAmount(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity
    {
        return $this->amount ?? null;
    }

    /**
     * A measured amount (or an amount that can potentially be measured). Note that
     * measured amounts include amounts that are not precisely quantified, including
     * amounts involving arbitrary units and floating currencies.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A percentage.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity $amount
     * @return static
     */
    public function setAmount(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRQuantity $amount): self
    {
        if (null === $amount) {
            unset($this->amount);
            return $this;
        }
        $this->amount = $amount;
        return $this;
    }

    /* class_default.php:201 */
    /**
     * @param \SimpleXMLElement $element
     * @param \Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerStartingMaterial $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerStartingMaterial
     * @throws \Exception
     */
    public static function xmlUnserialize(\SimpleXMLElement $element,
                                          UnserializeConfig $config,
                                          ?\Romeldev\Fhir\Types\ElementTypeInterface $type = null): self
    {
        if (null === $type) {
            $type = new static();
        } else if (!($type instanceof FHIRSubstancePolymerStartingMaterial)) {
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
            } else if (self::FIELD_CODE === $cen) {
                $type->setCode(FHIRCodeableConcept::xmlUnserialize($ce, $config));
            } else if (self::FIELD_CATEGORY === $cen) {
                $type->setCategory(FHIRCodeableConcept::xmlUnserialize($ce, $config));
            } else if (self::FIELD_IS_DEFINING === $cen) {
                $type->setIsDefining(FHIRBoolean::xmlUnserialize($ce, $config));
            } else if (self::FIELD_AMOUNT === $cen) {
                $type->setAmount(FHIRQuantity::xmlUnserialize($ce, $config));
            }
        }
        $attributes = $element->attributes();
        if (isset($attributes[self::FIELD_ID])) {
            $type->setId((string)$attributes[self::FIELD_ID]);
            $type->_setXMLFieldValueLocation(self::FIELD_ID, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_IS_DEFINING])) {
            if (isset($type->isDefining)) {
                $type->isDefining->setValue((string)$attributes[self::FIELD_IS_DEFINING]);
            } else {
                $type->setIsDefining((string)$attributes[self::FIELD_IS_DEFINING]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_IS_DEFINING, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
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
        if (isset($this->isDefining) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_IS_DEFINING]) {
            $xw->writeAttribute(self::FIELD_IS_DEFINING, $this->isDefining->_getValueAsString());
        }
        parent::xmlSerialize($xw, $config);
        if (isset($this->code)) {
            $xw->startElement(self::FIELD_CODE);
            $this->code->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->category)) {
            $xw->startElement(self::FIELD_CATEGORY);
            $this->category->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->isDefining)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_IS_DEFINING]
                || $this->isDefining->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_IS_DEFINING);
            $this->isDefining->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_IS_DEFINING]);
            $xw->endElement();
        }
        if (isset($this->amount)) {
            $xw->startElement(self::FIELD_AMOUNT);
            $this->amount->xmlSerialize($xw, $config);
            $xw->endElement();
        }
    }

    /**
     * @param \stdClass $decoded
     * @param \Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerStartingMaterial $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRSubstancePolymer\FHIRSubstancePolymerStartingMaterial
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
        } else if (!($type instanceof FHIRSubstancePolymerStartingMaterial)) {
            throw new \RuntimeException(sprintf(
                '%s::jsonUnserialize - $type must be instance of \\%s or null, %s seen.',
                ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                static::class,
                get_class($type)
            ));
        }
        parent::jsonUnserialize($decoded, $config, $type); 
        if (isset($decoded->code) || property_exists($decoded, self::FIELD_CODE)) {
            if (is_array($decoded->code)) {
                $type->setCode(FHIRCodeableConcept::jsonUnserialize(reset($decoded->code), $config));
            } else {
                $type->setCode(FHIRCodeableConcept::jsonUnserialize($decoded->code, $config));
            }
        }
        if (isset($decoded->category) || property_exists($decoded, self::FIELD_CATEGORY)) {
            if (is_array($decoded->category)) {
                $type->setCategory(FHIRCodeableConcept::jsonUnserialize(reset($decoded->category), $config));
            } else {
                $type->setCategory(FHIRCodeableConcept::jsonUnserialize($decoded->category, $config));
            }
        }
        if (isset($decoded->isDefining)
            || isset($decoded->_isDefining)
            || property_exists($decoded, self::FIELD_IS_DEFINING)
            || property_exists($decoded, self::FIELD_IS_DEFINING_EXT)) {
            $v = $decoded->_isDefining ?? new \stdClass();
            $v->value = $decoded->isDefining ?? null;
            $type->setIsDefining(FHIRBoolean::jsonUnserialize($v, $config));
        }
        if (isset($decoded->amount) || property_exists($decoded, self::FIELD_AMOUNT)) {
            if (is_array($decoded->amount)) {
                $type->setAmount(FHIRQuantity::jsonUnserialize(reset($decoded->amount), $config));
            } else {
                $type->setAmount(FHIRQuantity::jsonUnserialize($decoded->amount, $config));
            }
        }
        return $type;
    }

    /**
     * @return \stdClass
     */
    public function jsonSerialize()
    {
        $out = parent::jsonSerialize();
        if (isset($this->code)) {
            $out->code = $this->code;
        }
        if (isset($this->category)) {
            $out->category = $this->category;
        }
        if (isset($this->isDefining)) {
            if (null !== ($val = $this->isDefining->getValue())) {
                $out->isDefining = $val;
            }
            if ($this->isDefining->_nonValueFieldDefined()) {
                $ext = $this->isDefining->jsonSerialize();
                unset($ext->value);
                $out->_isDefining = $ext;
            }
        }
        if (isset($this->amount)) {
            $out->amount = $this->amount;
        }
        return $out;
    }
}