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
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCode;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRMeta;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRNarrative;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPublicationStatus;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource;
use Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPublicationStatusEnum;
use Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive;
use Romeldev\Fhir\Versions\R5\Types\FHIRResourceContainer;
use Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive;
use Romeldev\Fhir\Versions\R5\Version;
use Romeldev\Fhir\Versions\R5\VersionConstants;
use Romeldev\Fhir\Versions\R5\VersionContainedTypeInterface;
use Romeldev\Fhir\Versions\R5\VersionTypeMap;

/**
 * A ResearchSubject is a participant or object which is the recipient of
 * investigative activities in a research study.
 * If the element is present, it must have either a \@value, an \@id, or extensions
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class FHIRResearchSubject extends FHIRDomainResource implements VersionContainedTypeInterface
{
    use TypeValidationsTrait,
        JSONSerializationOptionsTrait,
        XMLSerializationOptionsTrait;

    // name of FHIR type this class describes
    public const FHIR_TYPE_NAME = VersionConstants::TYPE_NAME_RESEARCH_SUBJECT;

    /* class_default.php:56 */
    public const FIELD_IDENTIFIER = 'identifier';
    public const FIELD_STATUS = 'status';
    public const FIELD_STATUS_EXT = '_status';
    public const FIELD_PROGRESS = 'progress';
    public const FIELD_PERIOD = 'period';
    public const FIELD_STUDY = 'study';
    public const FIELD_SUBJECT = 'subject';
    public const FIELD_ASSIGNED_COMPARISON_GROUP = 'assignedComparisonGroup';
    public const FIELD_ASSIGNED_COMPARISON_GROUP_EXT = '_assignedComparisonGroup';
    public const FIELD_ACTUAL_COMPARISON_GROUP = 'actualComparisonGroup';
    public const FIELD_ACTUAL_COMPARISON_GROUP_EXT = '_actualComparisonGroup';
    public const FIELD_CONSENT = 'consent';

    /* class_default.php:75 */
    private const _FHIR_VALIDATION_RULES = [
        self::FIELD_STATUS => [
            MinOccursRule::NAME => 1,
        ],
        self::FIELD_STUDY => [
            MinOccursRule::NAME => 1,
        ],
        self::FIELD_SUBJECT => [
            MinOccursRule::NAME => 1,
        ],
    ];

    /* class_default.php:96 */
    private array $_valueXMLLocations = [
        self::FIELD_STATUS => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
        self::FIELD_ASSIGNED_COMPARISON_GROUP => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
        self::FIELD_ACTUAL_COMPARISON_GROUP => ValueXMLLocationEnum::CONTAINER_ATTRIBUTE,
    ];

    /* class_default.php:112 */
    /**
     * An identifier - identifies some entity uniquely and unambiguously. Typically
     * this is used for business identifiers.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Identifiers assigned to this research subject for a study.
     *
     * @var iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier> 
     */
    protected array $identifier;
    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The publication state of the resource (not of the subject).
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPublicationStatus 
     */
    protected FHIRPublicationStatus $status;
    /**
     * A ResearchSubject is a participant or object which is the recipient of
     * investigative activities in a research study.
     *
     * The current state (status) of the subject and resons for status change where
     * appropriate.
     *
     * @var iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress> 
     */
    protected array $progress;
    /**
     * A time period defined by a start and end date and optionally time.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The dates the subject began and ended their participation in the study.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod 
     */
    protected FHIRPeriod $period;
    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Reference to the study the subject is participating in.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference 
     */
    protected FHIRReference $study;
    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The record of the person, animal or other entity involved in the study.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference 
     */
    protected FHIRReference $subject;
    /**
     * Any combination of letters, numerals, "-" and ".", with a length limit of 64
     * characters. (This might be an integer, an unprefixed OID, UUID or any other
     * identifier pattern that meets these constraints.) Ids are case-insensitive.
     * RFC 4122
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * The name of the arm in the study the subject is expected to follow as part of
     * this study.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId 
     */
    protected FHIRId $assignedComparisonGroup;
    /**
     * Any combination of letters, numerals, "-" and ".", with a length limit of 64
     * characters. (This might be an integer, an unprefixed OID, UUID or any other
     * identifier pattern that meets these constraints.) Ids are case-insensitive.
     * RFC 4122
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * The name of the arm in the study the subject actually followed as part of this
     * study.
     *
     * @var \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId 
     */
    protected FHIRId $actualComparisonGroup;
    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A record of the patient's informed agreement to participate in the study.
     *
     * @var iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference> 
     */
    protected array $consent;

    /* constructor.php:61 */
    /**
     * FHIRResearchSubject Constructor
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId $id
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRMeta $meta
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRUriPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRUri $implicitRules
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRCode $language
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRNarrative $text
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRResourceContainer>|iterable<\Romeldev\Fhir\Versions\R5\VersionContainedTypeInterface> $contained
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $extension
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRExtension> $modifierExtension
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier> $identifier
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPublicationStatusEnum|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPublicationStatus $status
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress> $progress
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $period
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $study
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $subject
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId $assignedComparisonGroup
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId $actualComparisonGroup
     * @param null|iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference> $consent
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
                                ?iterable $identifier = null,
                                $status = null,
                                ?iterable $progress = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $period = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $study = null,
                                ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $subject = null,
                                $assignedComparisonGroup = null,
                                $actualComparisonGroup = null,
                                ?iterable $consent = null,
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
        if (null !== $identifier) {
            $this->setIdentifier(...$identifier);
        }
        if (null !== $status) {
            $this->setStatus($status);
        }
        if (null !== $progress) {
            $this->setProgress(...$progress);
        }
        if (null !== $period) {
            $this->setPeriod($period);
        }
        if (null !== $study) {
            $this->setStudy($study);
        }
        if (null !== $subject) {
            $this->setSubject($subject);
        }
        if (null !== $assignedComparisonGroup) {
            $this->setAssignedComparisonGroup($assignedComparisonGroup);
        }
        if (null !== $actualComparisonGroup) {
            $this->setActualComparisonGroup($actualComparisonGroup);
        }
        if (null !== $consent) {
            $this->setConsent(...$consent);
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
     * An identifier - identifies some entity uniquely and unambiguously. Typically
     * this is used for business identifiers.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Identifiers assigned to this research subject for a study.
     *
     * @return iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier>
     */
    public function getIdentifier(): array
    {
        return $this->identifier ?? [];
    }

    /**
     * @return \ArrayIterator<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier>
     */
    public function getIdentifierIterator(): iterable
    {
        if (!isset($this->identifier)) {
            return new \EmptyIterator();
        }
        return new \ArrayIterator($this->identifier);
    }

    /**
     * An identifier - identifies some entity uniquely and unambiguously. Typically
     * this is used for business identifiers.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Identifiers assigned to this research subject for a study.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier $identifier
     * @return static
     */
    public function addIdentifier(FHIRIdentifier $identifier): self
    {
        if (!isset($this->identifier)) {
            $this->identifier = [];
        }
        $this->identifier[] = $identifier;
        return $this;
    }

    /**
     * An identifier - identifies some entity uniquely and unambiguously. Typically
     * this is used for business identifiers.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Identifiers assigned to this research subject for a study.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRIdentifier ...$identifier
     * @return static
     */
    public function setIdentifier(FHIRIdentifier ...$identifier): self
    {
        if ([] === $identifier) {
            unset($this->identifier);
            return $this;
        }
        $this->identifier = $identifier;
        return $this;
    }

    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The publication state of the resource (not of the subject).
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPublicationStatus
     */
    public function getStatus(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPublicationStatus
    {
        return $this->status ?? null;
    }

    /**
     * If the element is present, it must have either a \@value, an \@id, or extensions
     *
     * The publication state of the resource (not of the subject).
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRCodePrimitive\FHIRPublicationStatusEnum|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRPublicationStatus $status
     * @return static
     */
    public function setStatus($status): self
    {
        if (null === $status) {
            unset($this->status);
            return $this;
        }
        if (!($status instanceof FHIRPublicationStatus)) {
            $status = new FHIRPublicationStatus(null, null, $status);
        }
        $this->status = $status;
        return $this;
    }

    /**
     * A ResearchSubject is a participant or object which is the recipient of
     * investigative activities in a research study.
     *
     * The current state (status) of the subject and resons for status change where
     * appropriate.
     *
     * @return iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress>
     */
    public function getProgress(): array
    {
        return $this->progress ?? [];
    }

    /**
     * @return \ArrayIterator<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress>
     */
    public function getProgressIterator(): iterable
    {
        if (!isset($this->progress)) {
            return new \EmptyIterator();
        }
        return new \ArrayIterator($this->progress);
    }

    /**
     * A ResearchSubject is a participant or object which is the recipient of
     * investigative activities in a research study.
     *
     * The current state (status) of the subject and resons for status change where
     * appropriate.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress $progress
     * @return static
     */
    public function addProgress(FHIRResearchSubjectProgress $progress): self
    {
        if (!isset($this->progress)) {
            $this->progress = [];
        }
        $this->progress[] = $progress;
        return $this;
    }

    /**
     * A ResearchSubject is a participant or object which is the recipient of
     * investigative activities in a research study.
     *
     * The current state (status) of the subject and resons for status change where
     * appropriate.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRBackboneElement\FHIRResearchSubject\FHIRResearchSubjectProgress ...$progress
     * @return static
     */
    public function setProgress(FHIRResearchSubjectProgress ...$progress): self
    {
        if ([] === $progress) {
            unset($this->progress);
            return $this;
        }
        $this->progress = $progress;
        return $this;
    }

    /**
     * A time period defined by a start and end date and optionally time.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The dates the subject began and ended their participation in the study.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod
     */
    public function getPeriod(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod
    {
        return $this->period ?? null;
    }

    /**
     * A time period defined by a start and end date and optionally time.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The dates the subject began and ended their participation in the study.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $period
     * @return static
     */
    public function setPeriod(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRPeriod $period): self
    {
        if (null === $period) {
            unset($this->period);
            return $this;
        }
        $this->period = $period;
        return $this;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Reference to the study the subject is participating in.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference
     */
    public function getStudy(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference
    {
        return $this->study ?? null;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * Reference to the study the subject is participating in.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $study
     * @return static
     */
    public function setStudy(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $study): self
    {
        if (null === $study) {
            unset($this->study);
            return $this;
        }
        $this->study = $study;
        return $this;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The record of the person, animal or other entity involved in the study.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference
     */
    public function getSubject(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference
    {
        return $this->subject ?? null;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * The record of the person, animal or other entity involved in the study.
     *
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $subject
     * @return static
     */
    public function setSubject(?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $subject): self
    {
        if (null === $subject) {
            unset($this->subject);
            return $this;
        }
        $this->subject = $subject;
        return $this;
    }

    /**
     * Any combination of letters, numerals, "-" and ".", with a length limit of 64
     * characters. (This might be an integer, an unprefixed OID, UUID or any other
     * identifier pattern that meets these constraints.) Ids are case-insensitive.
     * RFC 4122
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * The name of the arm in the study the subject is expected to follow as part of
     * this study.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId
     */
    public function getAssignedComparisonGroup(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId
    {
        return $this->assignedComparisonGroup ?? null;
    }

    /**
     * Any combination of letters, numerals, "-" and ".", with a length limit of 64
     * characters. (This might be an integer, an unprefixed OID, UUID or any other
     * identifier pattern that meets these constraints.) Ids are case-insensitive.
     * RFC 4122
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * The name of the arm in the study the subject is expected to follow as part of
     * this study.
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId $assignedComparisonGroup
     * @return static
     */
    public function setAssignedComparisonGroup($assignedComparisonGroup): self
    {
        if (null === $assignedComparisonGroup) {
            unset($this->assignedComparisonGroup);
            return $this;
        }
        if (!($assignedComparisonGroup instanceof FHIRId)) {
            $assignedComparisonGroup = new FHIRId(null, null, $assignedComparisonGroup);
        }
        $this->assignedComparisonGroup = $assignedComparisonGroup;
        return $this;
    }

    /**
     * Any combination of letters, numerals, "-" and ".", with a length limit of 64
     * characters. (This might be an integer, an unprefixed OID, UUID or any other
     * identifier pattern that meets these constraints.) Ids are case-insensitive.
     * RFC 4122
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * The name of the arm in the study the subject actually followed as part of this
     * study.
     *
     * @return null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId
     */
    public function getActualComparisonGroup(): ?\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId
    {
        return $this->actualComparisonGroup ?? null;
    }

    /**
     * Any combination of letters, numerals, "-" and ".", with a length limit of 64
     * characters. (This might be an integer, an unprefixed OID, UUID or any other
     * identifier pattern that meets these constraints.) Ids are case-insensitive.
     * RFC 4122
     * If the element is present, it must have either a \@value, an \@id referenced from
     * the Narrative, or extensions
     *
     * The name of the arm in the study the subject actually followed as part of this
     * study.
     *
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId $actualComparisonGroup
     * @return static
     */
    public function setActualComparisonGroup($actualComparisonGroup): self
    {
        if (null === $actualComparisonGroup) {
            unset($this->actualComparisonGroup);
            return $this;
        }
        if (!($actualComparisonGroup instanceof FHIRId)) {
            $actualComparisonGroup = new FHIRId(null, null, $actualComparisonGroup);
        }
        $this->actualComparisonGroup = $actualComparisonGroup;
        return $this;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A record of the patient's informed agreement to participate in the study.
     *
     * @return iterable<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference>
     */
    public function getConsent(): array
    {
        return $this->consent ?? [];
    }

    /**
     * @return \ArrayIterator<\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference>
     */
    public function getConsentIterator(): iterable
    {
        if (!isset($this->consent)) {
            return new \EmptyIterator();
        }
        return new \ArrayIterator($this->consent);
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A record of the patient's informed agreement to participate in the study.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference $consent
     * @return static
     */
    public function addConsent(FHIRReference $consent): self
    {
        if (!isset($this->consent)) {
            $this->consent = [];
        }
        $this->consent[] = $consent;
        return $this;
    }

    /**
     * A reference from one resource to another.
     * If the element is present, it must have a value for at least one of the defined
     * elements, an \@id referenced from the Narrative, or extensions
     *
     * A record of the patient's informed agreement to participate in the study.
     *
     * @param \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRDataType\FHIRReference ...$consent
     * @return static
     */
    public function setConsent(FHIRReference ...$consent): self
    {
        if ([] === $consent) {
            unset($this->consent);
            return $this;
        }
        $this->consent = $consent;
        return $this;
    }

    /* class_default.php:201 */
    /**
     * @param string|\SimpleXMLElement $element
     * @param null|\Romeldev\Fhir\Encoding\UnserializeConfig $config
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchSubject $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchSubject
     * @throws \Exception
     */
    public static function xmlUnserialize($element,
                                          ?\Romeldev\Fhir\Encoding\UnserializeConfig $config = null,
                                          ?\Romeldev\Fhir\Types\ResourceTypeInterface $type = null): self
    {
        if (null === $type) {
            $type = new static();
        } else if (!($type instanceof FHIRResearchSubject)) {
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
            } else if (self::FIELD_IDENTIFIER === $cen) {
                $type->addIdentifier(FHIRIdentifier::xmlUnserialize($ce, $config));
            } else if (self::FIELD_STATUS === $cen) {
                $type->setStatus(FHIRPublicationStatus::xmlUnserialize($ce, $config));
            } else if (self::FIELD_PROGRESS === $cen) {
                $type->addProgress(FHIRResearchSubjectProgress::xmlUnserialize($ce, $config));
            } else if (self::FIELD_PERIOD === $cen) {
                $type->setPeriod(FHIRPeriod::xmlUnserialize($ce, $config));
            } else if (self::FIELD_STUDY === $cen) {
                $type->setStudy(FHIRReference::xmlUnserialize($ce, $config));
            } else if (self::FIELD_SUBJECT === $cen) {
                $type->setSubject(FHIRReference::xmlUnserialize($ce, $config));
            } else if (self::FIELD_ASSIGNED_COMPARISON_GROUP === $cen) {
                $type->setAssignedComparisonGroup(FHIRId::xmlUnserialize($ce, $config));
            } else if (self::FIELD_ACTUAL_COMPARISON_GROUP === $cen) {
                $type->setActualComparisonGroup(FHIRId::xmlUnserialize($ce, $config));
            } else if (self::FIELD_CONSENT === $cen) {
                $type->addConsent(FHIRReference::xmlUnserialize($ce, $config));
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
        if (isset($attributes[self::FIELD_ASSIGNED_COMPARISON_GROUP])) {
            if (isset($type->assignedComparisonGroup)) {
                $type->assignedComparisonGroup->setValue((string)$attributes[self::FIELD_ASSIGNED_COMPARISON_GROUP]);
            } else {
                $type->setAssignedComparisonGroup((string)$attributes[self::FIELD_ASSIGNED_COMPARISON_GROUP]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_ASSIGNED_COMPARISON_GROUP, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
        }
        if (isset($attributes[self::FIELD_ACTUAL_COMPARISON_GROUP])) {
            if (isset($type->actualComparisonGroup)) {
                $type->actualComparisonGroup->setValue((string)$attributes[self::FIELD_ACTUAL_COMPARISON_GROUP]);
            } else {
                $type->setActualComparisonGroup((string)$attributes[self::FIELD_ACTUAL_COMPARISON_GROUP]);
            }
            $type->_setXMLFieldValueLocation(self::FIELD_ACTUAL_COMPARISON_GROUP, ValueXMLLocationEnum::PARENT_ATTRIBUTE);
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
            $xw->openRootNode('ResearchSubject', $this->_getSourceXMLNS());
        }
        if (isset($this->status) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_STATUS]) {
            $xw->writeAttribute(self::FIELD_STATUS, $this->status->_getValueAsString());
        }
        if (isset($this->assignedComparisonGroup) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_ASSIGNED_COMPARISON_GROUP]) {
            $xw->writeAttribute(self::FIELD_ASSIGNED_COMPARISON_GROUP, $this->assignedComparisonGroup->_getValueAsString());
        }
        if (isset($this->actualComparisonGroup) && ValueXMLLocationEnum::PARENT_ATTRIBUTE === $this->_valueXMLLocations[self::FIELD_ACTUAL_COMPARISON_GROUP]) {
            $xw->writeAttribute(self::FIELD_ACTUAL_COMPARISON_GROUP, $this->actualComparisonGroup->_getValueAsString());
        }
        parent::xmlSerialize($xw, $config);
        if (isset($this->identifier)) {
            foreach ($this->identifier as $v) {
                $xw->startElement(self::FIELD_IDENTIFIER);
                $v->xmlSerialize($xw, $config);
                $xw->endElement();
            }
        }
        if (isset($this->status)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_STATUS]
                || $this->status->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_STATUS);
            $this->status->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_STATUS]);
            $xw->endElement();
        }
        if (isset($this->progress)) {
            foreach ($this->progress as $v) {
                $xw->startElement(self::FIELD_PROGRESS);
                $v->xmlSerialize($xw, $config);
                $xw->endElement();
            }
        }
        if (isset($this->period)) {
            $xw->startElement(self::FIELD_PERIOD);
            $this->period->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->study)) {
            $xw->startElement(self::FIELD_STUDY);
            $this->study->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->subject)) {
            $xw->startElement(self::FIELD_SUBJECT);
            $this->subject->xmlSerialize($xw, $config);
            $xw->endElement();
        }
        if (isset($this->assignedComparisonGroup)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_ASSIGNED_COMPARISON_GROUP]
                || $this->assignedComparisonGroup->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_ASSIGNED_COMPARISON_GROUP);
            $this->assignedComparisonGroup->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_ASSIGNED_COMPARISON_GROUP]);
            $xw->endElement();
        }
        if (isset($this->actualComparisonGroup)
            && (ValueXMLLocationEnum::PARENT_ATTRIBUTE !== $this->_valueXMLLocations[self::FIELD_ACTUAL_COMPARISON_GROUP]
                || $this->actualComparisonGroup->_nonValueFieldDefined())) {
            $xw->startElement(self::FIELD_ACTUAL_COMPARISON_GROUP);
            $this->actualComparisonGroup->xmlSerialize($xw, $config, $this->_valueXMLLocations[self::FIELD_ACTUAL_COMPARISON_GROUP]);
            $xw->endElement();
        }
        if (isset($this->consent)) {
            foreach ($this->consent as $v) {
                $xw->startElement(self::FIELD_CONSENT);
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
     * @param null|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchSubject $type
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchSubject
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
        } else if (!($type instanceof FHIRResearchSubject)) {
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
        if (isset($decoded->identifier) || property_exists($decoded, self::FIELD_IDENTIFIER)) {
            if (is_object($decoded->identifier)) {
                $vals = [$decoded->identifier];
                $type->_setJSONFieldElideSingletonArray(self::FIELD_IDENTIFIER, true);
            } else {
                $vals = $decoded->identifier;
            }
            foreach($vals as $v) {
                $type->addIdentifier(FHIRIdentifier::jsonUnserialize($v, $config));
            }
        }
        if (isset($decoded->status)
            || isset($decoded->_status)
            || property_exists($decoded, self::FIELD_STATUS)
            || property_exists($decoded, self::FIELD_STATUS_EXT)) {
            $v = $decoded->_status ?? new \stdClass();
            $v->value = $decoded->status ?? null;
            $type->setStatus(FHIRPublicationStatus::jsonUnserialize($v, $config));
        }
        if (isset($decoded->progress) || property_exists($decoded, self::FIELD_PROGRESS)) {
            if (is_object($decoded->progress)) {
                $vals = [$decoded->progress];
                $type->_setJSONFieldElideSingletonArray(self::FIELD_PROGRESS, true);
            } else {
                $vals = $decoded->progress;
            }
            foreach($vals as $v) {
                $type->addProgress(FHIRResearchSubjectProgress::jsonUnserialize($v, $config));
            }
        }
        if (isset($decoded->period) || property_exists($decoded, self::FIELD_PERIOD)) {
            if (is_array($decoded->period)) {
                $type->setPeriod(FHIRPeriod::jsonUnserialize(reset($decoded->period), $config));
            } else {
                $type->setPeriod(FHIRPeriod::jsonUnserialize($decoded->period, $config));
            }
        }
        if (isset($decoded->study) || property_exists($decoded, self::FIELD_STUDY)) {
            if (is_array($decoded->study)) {
                $type->setStudy(FHIRReference::jsonUnserialize(reset($decoded->study), $config));
            } else {
                $type->setStudy(FHIRReference::jsonUnserialize($decoded->study, $config));
            }
        }
        if (isset($decoded->subject) || property_exists($decoded, self::FIELD_SUBJECT)) {
            if (is_array($decoded->subject)) {
                $type->setSubject(FHIRReference::jsonUnserialize(reset($decoded->subject), $config));
            } else {
                $type->setSubject(FHIRReference::jsonUnserialize($decoded->subject, $config));
            }
        }
        if (isset($decoded->assignedComparisonGroup)
            || isset($decoded->_assignedComparisonGroup)
            || property_exists($decoded, self::FIELD_ASSIGNED_COMPARISON_GROUP)
            || property_exists($decoded, self::FIELD_ASSIGNED_COMPARISON_GROUP_EXT)) {
            $v = $decoded->_assignedComparisonGroup ?? new \stdClass();
            $v->value = $decoded->assignedComparisonGroup ?? null;
            $type->setAssignedComparisonGroup(FHIRId::jsonUnserialize($v, $config));
        }
        if (isset($decoded->actualComparisonGroup)
            || isset($decoded->_actualComparisonGroup)
            || property_exists($decoded, self::FIELD_ACTUAL_COMPARISON_GROUP)
            || property_exists($decoded, self::FIELD_ACTUAL_COMPARISON_GROUP_EXT)) {
            $v = $decoded->_actualComparisonGroup ?? new \stdClass();
            $v->value = $decoded->actualComparisonGroup ?? null;
            $type->setActualComparisonGroup(FHIRId::jsonUnserialize($v, $config));
        }
        if (isset($decoded->consent) || property_exists($decoded, self::FIELD_CONSENT)) {
            if (is_object($decoded->consent)) {
                $vals = [$decoded->consent];
                $type->_setJSONFieldElideSingletonArray(self::FIELD_CONSENT, true);
            } else {
                $vals = $decoded->consent;
            }
            foreach($vals as $v) {
                $type->addConsent(FHIRReference::jsonUnserialize($v, $config));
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
        if (isset($this->identifier) && [] !== $this->identifier) {
            if ($this->_getJSONFieldElideSingletonArray(self::FIELD_IDENTIFIER) && 1 === count($this->identifier)) {
                $out->identifier = $this->identifier[0];
            } else {
                $out->identifier = $this->identifier;
            }
        }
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
        if (isset($this->progress) && [] !== $this->progress) {
            if ($this->_getJSONFieldElideSingletonArray(self::FIELD_PROGRESS) && 1 === count($this->progress)) {
                $out->progress = $this->progress[0];
            } else {
                $out->progress = $this->progress;
            }
        }
        if (isset($this->period)) {
            $out->period = $this->period;
        }
        if (isset($this->study)) {
            $out->study = $this->study;
        }
        if (isset($this->subject)) {
            $out->subject = $this->subject;
        }
        if (isset($this->assignedComparisonGroup)) {
            if (null !== ($val = $this->assignedComparisonGroup->getValue())) {
                $out->assignedComparisonGroup = $val;
            }
            if ($this->assignedComparisonGroup->_nonValueFieldDefined()) {
                $ext = $this->assignedComparisonGroup->jsonSerialize();
                unset($ext->value);
                $out->_assignedComparisonGroup = $ext;
            }
        }
        if (isset($this->actualComparisonGroup)) {
            if (null !== ($val = $this->actualComparisonGroup->getValue())) {
                $out->actualComparisonGroup = $val;
            }
            if ($this->actualComparisonGroup->_nonValueFieldDefined()) {
                $ext = $this->actualComparisonGroup->jsonSerialize();
                unset($ext->value);
                $out->_actualComparisonGroup = $ext;
            }
        }
        if (isset($this->consent) && [] !== $this->consent) {
            if ($this->_getJSONFieldElideSingletonArray(self::FIELD_CONSENT) && 1 === count($this->consent)) {
                $out->consent = $this->consent[0];
            } else {
                $out->consent = $this->consent;
            }
        }
        $out->resourceType = $this->_getResourceType();
        return $out;
    }
}