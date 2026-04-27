<?php declare(strict_types=1);

namespace Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource;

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
use Romeldev\Fhir\Constants;
use Romeldev\Fhir\Encoding\JSONSerializationOptionsTrait;
use Romeldev\Fhir\Encoding\SerializeConfig;
use Romeldev\Fhir\Encoding\UnserializeConfig;
use Romeldev\Fhir\Encoding\ValueXMLLocationEnum;
use Romeldev\Fhir\Encoding\XMLSerializationOptionsTrait;
use Romeldev\Fhir\Encoding\XMLWriter;
use Romeldev\Fhir\FHIRVersion;
use Romeldev\Fhir\Types\ResourceTypeInterface;
use Romeldev\Fhir\Validation\Rules\MinOccursRule;
use Romeldev\Fhir\Validation\TypeValidationsTrait;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCode;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRMeta;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRNarrative;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionRuleCombining;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionStatus;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource;
use Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPermissionRuleCombiningEnum;
use Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPermissionStatusEnum;
use Romeldev\Fhir\Versions\R5\Types\FHIRDateTimePrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRResourceContainer;
use Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive;
use Romeldev\Fhir\Versions\R5\Version;
use Romeldev\Fhir\Versions\R5\VersionConstants;
use Romeldev\Fhir\Versions\R5\VersionContainedTypeInterface;
use Romeldev\Fhir\Versions\R5\VersionTypeMap;

/**
 * Permission resource holds access rules for a given data and context.
 * If the element is present, it must have either a \@value, an \@id, or extensions
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class FHIRPermission extends FHIRDomainResource implements VersionContainedTypeInterface
{
    use TypeValidationsTrait,
        JSONSerializationOptionsTrait,
        XMLSerializationOptionsTrait;

    // name of FHIR type this class describes
    public const FHIR_TYPE_NAME = VersionConstants::TYPE_NAME_PERMISSION;

    /* class_default.php:56 */
    public const FIELD_STATUS = 'status';
    public const FIELD_STATUS_EXT = '_status';
    public const FIELD_ASSERTER = 'asserter';
    public const FIELD_DATE = 'date';
    public const FIELD_DATE_EXT = '_date';
    public const FIELD_VALIDITY = 'validity';
    public const FIELD_JUSTIFICATION = 'justification';
    public const FIELD_COMBINING = 'combining';
    public const FIELD_COMBINING_EXT = '_combining';
    public const FIELD_RULE = 'rule';

    /* class_default.php:75 */
    private const _FHIR_VALIDATION_RULES = [
        self::FIELD_STATUS => [
            MinOccursRule::NAME => 1,
        ],
        self::FIELD_COMBINING => [
            MinOccursRule::NAME => 1,
        ],
    ];

    /* class_default.php:96 */
    private array $_valueXMLLocations = [
        self::FIELD_STATUS => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
        self::FIELD_COMBINING => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
    ];

    /* class_default.php:112 */
    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Status.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionStatus 
     */
    protected FHIRPermissionStatus $status;
    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The person or entity that asserts the permission.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference 
     */
    protected FHIRReference $asserter;
    /**
     * A date, date-time or partial date (e.g. just year or year + month). If hours and
     * minutes are specified, a UTC offset SHALL be populated. The format is a union of
     * the schema types gYear, gYearMonth, date and dateTime. Seconds must be provided
     * due to schema type constraints but may be zero-filled and may be ignored. Dates
     * SHALL be valid dates.
     * UTC offset is allowed for dates and partial dates
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The date that permission was asserted.
     *
     * @var iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime> 
     */
    protected array $date;
    /**
     * A time period defined by a start and end date and optionally time.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The period in which the permission is active.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod 
     */
    protected FHIRPeriod $validity;
    /**
     * Permission resource holds access rules for a given data and context.
     *
     * The asserted justification for using the data.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification 
     */
    protected FHIRPermissionJustification $justification;
    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Defines a procedure for arriving at an access decision given the set of rules.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionRuleCombining 
     */
    protected FHIRPermissionRuleCombining $combining;
    /**
     * Permission resource holds access rules for a given data and context.
     *
     * A set of rules.
     *
     * @var iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule> 
     */
    protected array $rule;

    /* constructor.php:61 */
    /**
     * FHIRPermission Constructor
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId $id
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRMeta $meta
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri $implicitRules
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCode $language
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRNarrative $text
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRResourceContainer>|iterable<\Romeldev\Fhir\Versions\R5\VersionContainedTypeInterface> $contained
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $extension
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $modifierExtension
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPermissionStatusEnum|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionStatus $status
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $asserter
     * @param null|iterable<string>|iterable<\DateTimeInterface>|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRDateTimePrimitive>|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime> $date
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $validity
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification $justification
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPermissionRuleCombiningEnum|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionRuleCombining $combining
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule> $rule
     * @param null|string[] $fhirComments
     */
    public function __construct($id = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRMeta $meta = null,
                                $implicitRules = null,
                                $language = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRNarrative $text = null,
                                ?iterable $contained = null,
                                ?iterable $extension = null,
                                ?iterable $modifierExtension = null,
                                $status = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $asserter = null,
                                ?iterable $date = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $validity = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification $justification = null,
                                $combining = null,
                                ?iterable $rule = null,
                                ?iterable $fhirComments = null)
    {
        parent::__construct($id,
                            $meta,
                            $implicitRules,
                            $language,
                            $text,
                            $contained,
                            $extension,
                            $modifierExtension,
                            $fhirComments);
        if (null !== $status) {
            $this->setStatus($status);
        }
        if (null !== $asserter) {
            $this->setAsserter($asserter);
        }
        if (null !== $date) {
            $this->setDate(...$date);
        }
        if (null !== $validity) {
            $this->setValidity($validity);
        }
        if (null !== $justification) {
            $this->setJustification($justification);
        }
        if (null !== $combining) {
            $this->setCombining($combining);
        }
        if (null !== $rule) {
            $this->setRule(...$rule);
        }
    }

    /* class_default.php:145 */
    public function _getFHIRTypeName(): string
    {
        return self::FHIR_TYPE_NAME;
    }

    /* class_default.php:163 */
    public function _getResourceType(): string
    {
        return static::FHIR_TYPE_NAME;
    }

    /* class_default.php:174 */
    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Status.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionStatus
     */
    public function getStatus(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionStatus
    {
        return $this->status ?? null;
    }

    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Status.
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPermissionStatusEnum|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionStatus $status
     * @return static
     */
    public function setStatus($status): self
    {
        if (null === $status) {
            unset($this->status);
            return $this;
        }
        if (!($status instanceof FHIRPermissionStatus)) {
            $status = new FHIRPermissionStatus(null, null, $status);
        }
        $this->status = $status;
        return $this;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The person or entity that asserts the permission.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference
     */
    public function getAsserter(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference
    {
        return $this->asserter ?? null;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The person or entity that asserts the permission.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $asserter
     * @return static
     */
    public function setAsserter(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $asserter): self
    {
        if (null === $asserter) {
            unset($this->asserter);
            return $this;
        }
        $this->asserter = $asserter;
        return $this;
    }

    /**
     * A date, date-time or partial date (e.g. just year or year + month). If hours and
     * minutes are specified, a UTC offset SHALL be populated. The format is a union of
     * the schema types gYear, gYearMonth, date and dateTime. Seconds must be provided
     * due to schema type constraints but may be zero-filled and may be ignored. Dates
     * SHALL be valid dates.
     * UTC offset is allowed for dates and partial dates
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The date that permission was asserted.
     *
     * @return iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime>
     */
    public function getDate(): array
    {
        return $this->date ?? [];
    }

    /**
     * @return \ArrayIterator<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime>
     */
    public function getDateIterator(): iterable
    {
        if (!isset($this->date)) {
            return new \EmptyIterator();
        }
        return new \ArrayIterator($this->date);
    }

    /**
     * A date, date-time or partial date (e.g. just year or year + month). If hours and
     * minutes are specified, a UTC offset SHALL be populated. The format is a union of
     * the schema types gYear, gYearMonth, date and dateTime. Seconds must be provided
     * due to schema type constraints but may be zero-filled and may be ignored. Dates
     * SHALL be valid dates.
     * UTC offset is allowed for dates and partial dates
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The date that permission was asserted.
     *
     * @param string|\DateTimeInterface|\Romeldev\Fhir\Versions\R5\Types\FHIRDateTimePrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime $date
     * @return static
     */
    public function addDate($date): self
    {
        if (!($date instanceof FHIRDateTime)) {
            $date = new FHIRDateTime(null, null, $date);
        }
        if (!isset($this->date)) {
            $this->date = [];
        }
        $this->date[] = $date;
        return $this;
    }

    /**
     * A date, date-time or partial date (e.g. just year or year + month). If hours and
     * minutes are specified, a UTC offset SHALL be populated. The format is a union of
     * the schema types gYear, gYearMonth, date and dateTime. Seconds must be provided
     * due to schema type constraints but may be zero-filled and may be ignored. Dates
     * SHALL be valid dates.
     * UTC offset is allowed for dates and partial dates
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The date that permission was asserted.
     *
     * @param string|\DateTimeInterface|\Romeldev\Fhir\Versions\R5\Types\FHIRDateTimePrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDateTime ...$date
     * @return static
     */
    public function setDate(...$date): self
    {
        if ([] === $date) {
            unset($this->date);
            return $this;
        }
        $this->date = [];
        foreach($date as $v) {
            if ($v instanceof FHIRDateTime) {
                $this->date[] = $v;
            } else {
                $this->date[] = new FHIRDateTime(null, null, $v);
            }
        }
        return $this;
    }

    /**
     * A time period defined by a start and end date and optionally time.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The period in which the permission is active.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod
     */
    public function getValidity(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod
    {
        return $this->validity ?? null;
    }

    /**
     * A time period defined by a start and end date and optionally time.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The period in which the permission is active.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $validity
     * @return static
     */
    public function setValidity(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $validity): self
    {
        if (null === $validity) {
            unset($this->validity);
            return $this;
        }
        $this->validity = $validity;
        return $this;
    }

    /**
     * Permission resource holds access rules for a given data and context.
     *
     * The asserted justification for using the data.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification
     */
    public function getJustification(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification
    {
        return $this->justification ?? null;
    }

    /**
     * Permission resource holds access rules for a given data and context.
     *
     * The asserted justification for using the data.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification $justification
     * @return static
     */
    public function setJustification(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionJustification $justification): self
    {
        if (null === $justification) {
            unset($this->justification);
            return $this;
        }
        $this->justification = $justification;
        return $this;
    }

    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Defines a procedure for arriving at an access decision given the set of rules.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionRuleCombining
     */
    public function getCombining(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionRuleCombining
    {
        return $this->combining ?? null;
    }

    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * Defines a procedure for arriving at an access decision given the set of rules.
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPermissionRuleCombiningEnum|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPermissionRuleCombining $combining
     * @return static
     */
    public function setCombining($combining): self
    {
        if (null === $combining) {
            unset($this->combining);
            return $this;
        }
        if (!($combining instanceof FHIRPermissionRuleCombining)) {
            $combining = new FHIRPermissionRuleCombining(null, null, $combining);
        }
        $this->combining = $combining;
        return $this;
    }

    /**
     * Permission resource holds access rules for a given data and context.
     *
     * A set of rules.
     *
     * @return iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule>
     */
    public function getRule(): array
    {
        return $this->rule ?? [];
    }

    /**
     * @return \ArrayIterator<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule>
     */
    public function getRuleIterator(): iterable
    {
        if (!isset($this->rule)) {
            return new \EmptyIterator();
        }
        return new \ArrayIterator($this->rule);
    }

    /**
     * Permission resource holds access rules for a given data and context.
     *
     * A set of rules.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule $rule
     * @return static
     */
    public function addRule(FHIRPermissionRule $rule): self
    {
        if (!isset($this->rule)) {
            $this->rule = [];
        }
        $this->rule[] = $rule;
        return $this;
    }

    /**
     * Permission resource holds access rules for a given data and context.
     *
     * A set of rules.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRPermission\FHIRPermissionRule ...$rule
     * @return static
     */
    public function setRule(FHIRPermissionRule ...$rule): self
    {
        if ([] === $rule) {
            unset($this->rule);
            return $this;
        }
        $this->rule = $rule;
        return $this;
    }

    /* class_default.php:201 */
    /**
     * @param string|\SimpleXMLElement $element
     * @param null|\Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPermission $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPermission
     * @throws \Exception
     */
    public static function xmlUnserialize($element,
                                          ?\Romeldev\Fhir\Encoding\UnserializeConfig $config = null,
                                          ?\Romeldev\Fhir\Types\ResourceTypeInterface $type = null): self
    {
        if (null === $type) {
            $type = new static();
        } else if (!($type instanceof FHIRPermission)) {
            throw new \RuntimeException(sprintf(
                '%s::xmlUnserialize - $type must be instance of \\%s or null, %s seen.',
                ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                static::class,
                get_class($type)
            ));
        }
        if (null === $config) {
            $config = (new Version())->getConfig()->getUnserializeConfig();
        }
        if (is_string($element)) {
            $element = new \SimpleXMLElement($element, $config->getLibxmlOpts());
        }
        if (null !== ($ns = $element->getNamespaces()[''] ?? null)) {
            $type->_setSourceXMLNS((string)$ns);
        }
        foreach ($element->children() as $ce) {
            $cen = $ce->getName();
            if (self::FIELD_ID === $cen) {
                $type->setId(FHIRId::xmlUnserialize($ce, $config));
            } else if (self::FIELD_META === $cen) {
                $type->setMeta(FHIRMeta::xmlUnserialize($ce, $config));
            } else if (self::FIELD_IMPLICIT_RULES === $cen) {
                $type->setImplicitRules(FHIRUri::xmlUnserialize($ce, $config));
            } else if (self::FIELD_LANGUAGE === $cen) {
                $type->setLanguage(FHIRCode::xmlUnserialize($ce, $config));
            } else if (self::FIELD_TEXT === $cen) {
                $type->setText(FHIRNarrative::xmlUnserialize($ce, $config));
            } else if (self::FIELD_CONTAINED === $cen) {
                foreach ($ce->children() as $cen) {
                    /** @var \Romeldev\Fhir\Versions\R5\VersionContainedTypeInterface $cn */
                    $cn = VersionTypeMap::mustGetContainedTypeClassnameFromXML($cen);
                    $type->addContained($cn::xmlUnserialize($cen, $config));
                }
            } else if (self::FIELD_EXTENSION === $cen) {
                $type->addExtension(FHIRExtension::xmlUnserialize($ce, $config));
            } else if (self::FIELD_MODIFIER_EXTENSION === $cen) {
                $type->addModifierExtension(FHIRExtension::xmlUnserialize($ce, $config));
            } else if (self::FIELD_STATUS === $cen) {
                $type->setStatus(FHIRPermissionStatus::xmlUnserialize($ce, $config));
            } else if (self::FIELD_ASSERTER === $cen) {
                $type->setAsserter(FHIRReference::xmlUnserialize($ce, $config));
            } else if (self::FIELD_DATE === $cen) {
                $type->addDate(FHIRDateTime::xmlUnserialize($ce, $config));
            } else if (self::FIELD_VALIDITY === $cen) {
                $type->setValidity(FHIRPeriod::xmlUnserialize($ce, $config));
            } else if (self::FIELD_JUSTIFICATION === $cen) {
                $type->setJustification(FHIRPermissionJustification::xmlUnserialize($ce, $config));
            } else if (self::FIELD_COMBINING === $cen) {
                $type->setCombining(FHIRPermissionRuleCombining::xmlUnserialize($ce, $config));
            } else if (self::FIELD_RULE === $cen) {
                $type->addRule(FHIRPermissionRule::xmlUnserialize($ce, $config));
            }
        }
        $attributes = $element->attributes();
        if (isset($attributes[self::FIELD_ID])) {
            if (isset($type->id)) {
                $type->id->setValue((string)$attributes[self::FIELD_ID]);
            } else {
                $type->setId((string)$attributes[self::FIELD_ID]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_ID, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_IMPLICIT_RULES])) {
            if (isset($type->implicitRules)) {
                $type->implicitRules->setValue((string)$attributes[self::FIELD_IMPLICIT_RULES]);
            } else {
                $type->setImplicitRules((string)$attributes[self::FIELD_IMPLICIT_RULES]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_IMPLICIT_RULES, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_LANGUAGE])) {
            if (isset($type->language)) {
                $type->language->setValue((string)$attributes[self::FIELD_LANGUAGE]);
            } else {
                $type->setLanguage((string)$attributes[self::FIELD_LANGUAGE]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_LANGUAGE, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_STATUS])) {
            if (isset($type->status)) {
                $type->status->setValue((string)$attributes[self::FIELD_STATUS]);
            } else {
                $type->setStatus((string)$attributes[self::FIELD_STATUS]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_STATUS, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_COMBINING])) {
            if (isset($type->combining)) {
                $type->combining->setValue((string)$attributes[self::FIELD_COMBINING]);
            } else {
                $type->setCombining((string)$attributes[self::FIELD_COMBINING]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_COMBINING, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        return $type;
    }

    /**
     * @param null|\Romeldev\Fhir\Encoding\XMLWriter $xw
     * @param null|\Romeldev\Fhir\Encoding\SerializeConfig $config
     * @return \Romeldev\Fhir\Encoding\XMLWriter
     */
    public function xmlSerialize(?\Romeldev\Fhir\Encoding\XMLWriter $xw = null,
                                 ?\Romeldev\Fhir\Encoding\SerializeConfig $config = null): XMLWriter
    {
        if (null === $config) {
            $config = (new Version())->getConfig()->getSerializeConfig();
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
            $xw->openRootNode('Permission', $this->_getSourceXMLNS());
        }
        if (isset($this->status) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_STATUS]) {
            $xw->writeAttribute(self::FIELD_STATUS, $this->status->_getValueAsString());
        }
        if (isset($this->combining) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_COMBINING]) {
            $xw->writeAttribute(self::FIELD_COMBINING, $this->combining->_getValueAsString());
        }
        parent::xmlSerialize($xw, $config);
        if (isset($this->status)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_STATUS]
                || $this->status->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_STATUS);
            $this->status->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_STATUS]);
            $xw->endElement();
        }
        if (isset($this->asserter)) {
            $xw->startElement(self::FIELD_ASSERTER);
            $this->asserter->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->date) && [] !== $this->date) {
            foreach($this->date as $v) {
                $xw->startElement(self::FIELD_DATE);
                $v->xmlSerialize($xw, $config);
                $xw->endElement();
            }
        }
        if (isset($this->validity)) {
            $xw->startElement(self::FIELD_VALIDITY);
            $this->validity->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->justification)) {
            $xw->startElement(self::FIELD_JUSTIFICATION);
            $this->justification->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->combining)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_COMBINING]
                || $this->combining->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_COMBINING);
            $this->combining->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_COMBINING]);
            $xw->endElement();
        }
        if (isset($this->rule)) {
            foreach ($this->rule as $v) {
                $xw->startElement(self::FIELD_RULE);
                $v->xmlSerialize($xw, $config);
                $xw->endElement();
            }
        }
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
     * @param null|\Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPermission $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPermission
     * @throws \Exception
     */
    public static function jsonUnserialize($decoded,
                                           ?\Romeldev\Fhir\Encoding\UnserializeConfig $config = null,
                                           ?\Romeldev\Fhir\Types\ResourceTypeInterface $type = null): self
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
        } else if (!($type instanceof FHIRPermission)) {
            throw new \RuntimeException(sprintf(
                '%s::jsonUnserialize - $type must be instance of \\%s or null, %s seen.',
                ltrim(substr(__CLASS__, (int)strrpos(__CLASS__, '\\')), '\\'),
                static::class,
                get_class($type)
            ));
        }
        if (null === $config) {
            $config = (new Version())->getConfig()->getUnserializeConfig();
        }
        if (is_string($decoded)) {
            $decoded = json_decode($decoded,
                                false,
                                $config->getJSONDecodeMaxDepth(),
                                $config->getJSONDecodeOpts());
        }
        parent::jsonUnserialize($decoded, $config, $type); 
        if (isset($decoded->status)
            || isset($decoded->_status)
            || property_exists($decoded, self::FIELD_STATUS)
            || property_exists($decoded, self::FIELD_STATUS_EXT)) {
            $v = $decoded->_status ?? new \stdClass();
            $v->value = $decoded->status ?? null;
            $type->setStatus(FHIRPermissionStatus::jsonUnserialize($v, $config));
        }
        if (isset($decoded->asserter) || property_exists($decoded, self::FIELD_ASSERTER)) {
            if (is_array($decoded->asserter)) {
                $type->setAsserter(FHIRReference::jsonUnserialize(reset($decoded->asserter), $config));
            } else {
                $type->setAsserter(FHIRReference::jsonUnserialize($decoded->asserter, $config));
            }
        }
        if (isset($decoded->date)
            || isset($decoded->_date)
            || property_exists($decoded, self::FIELD_DATE)
            || property_exists($decoded, self::FIELD_DATE_EXT)) {
            $vals = (array)($decoded->date ?? []);
            $exts = (array)($decoded->_date ?? []);
            $valCnt = count($vals);
            $extCnt = count($exts);
            if ($extCnt > $valCnt) {
                $valCnt = $extCnt;
            }
            for ($i = 0; $i < $valCnt; $i++) {
                $v = $exts[$i] ?? new \stdClass();
                $v->value = $vals[$i] ?? null;
                $type->addDate(FHIRDateTime::jsonUnserialize($v, $config));
            }
        }
        if (isset($decoded->validity) || property_exists($decoded, self::FIELD_VALIDITY)) {
            if (is_array($decoded->validity)) {
                $type->setValidity(FHIRPeriod::jsonUnserialize(reset($decoded->validity), $config));
            } else {
                $type->setValidity(FHIRPeriod::jsonUnserialize($decoded->validity, $config));
            }
        }
        if (isset($decoded->justification) || property_exists($decoded, self::FIELD_JUSTIFICATION)) {
            if (is_array($decoded->justification)) {
                $type->setJustification(FHIRPermissionJustification::jsonUnserialize(reset($decoded->justification), $config));
            } else {
                $type->setJustification(FHIRPermissionJustification::jsonUnserialize($decoded->justification, $config));
            }
        }
        if (isset($decoded->combining)
            || isset($decoded->_combining)
            || property_exists($decoded, self::FIELD_COMBINING)
            || property_exists($decoded, self::FIELD_COMBINING_EXT)) {
            $v = $decoded->_combining ?? new \stdClass();
            $v->value = $decoded->combining ?? null;
            $type->setCombining(FHIRPermissionRuleCombining::jsonUnserialize($v, $config));
        }
        if (isset($decoded->rule) || property_exists($decoded, self::FIELD_RULE)) {
            if (is_object($decoded->rule)) {
                $vals = [$decoded->rule];
                $type->_setJSONFieldElideSingletonArray(self::FIELD_RULE, true);
            } else {
                $vals = $decoded->rule;
            }
            foreach($vals as $v) {
                $type->addRule(FHIRPermissionRule::jsonUnserialize($v, $config));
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
        if (isset($this->status)) {
            if (null !== ($val = $this->status->getValue())) {
                $out->status = $val;
            }
            if ($this->status->_nonValueFieldDefined()) {
                $ext = $this->status->jsonSerialize();
                unset($ext->value);
                $out->_status = $ext;
            }
        }
        if (isset($this->asserter)) {
            $out->asserter = $this->asserter;
        }
        if (isset($this->date) && [] !== $this->date) {
            $vals = [];
            $exts = [];
            $hasVals = false;
            $hasExts = false;
            foreach ($this->date as $v) {
                $val = $v->getValue();
                if (null !== $val) {
                    $hasVals = true;
                    $vals[] = $val;
                } else {
                    $vals[] = null;
                }
                if ($v->_nonValueFieldDefined()) {
                    $hasExts = true;
                    $ext = $v->jsonSerialize();
                    unset($ext->value);
                    $exts[] = $ext;
                } else {
                    $exts[] = null;
                }
            }
            if ($hasVals) {
                $out->date = $vals;
            }
            if ($hasExts) {
                $out->_date = $exts;
            }
        }
        if (isset($this->validity)) {
            $out->validity = $this->validity;
        }
        if (isset($this->justification)) {
            $out->justification = $this->justification;
        }
        if (isset($this->combining)) {
            if (null !== ($val = $this->combining->getValue())) {
                $out->combining = $val;
            }
            if ($this->combining->_nonValueFieldDefined()) {
                $ext = $this->combining->jsonSerialize();
                unset($ext->value);
                $out->_combining = $ext;
            }
        }
        if (isset($this->rule) && [] !== $this->rule) {
            if ($this->_getJSONFieldElideSingletonArray(self::FIELD_RULE) && 1 === count($this->rule)) {
                $out->rule = $this->rule[0];
            } else {
                $out->rule = $this->rule;
            }
        }
        $out->resourceType = $this->_getResourceType();
        return $out;
    }
}