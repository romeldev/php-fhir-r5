<?php declare(strict_types=1);

namespace Romeldev\Fhir\Versions\R5;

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
use Romeldev\Fhir\Client\ClientErrorException;
use Romeldev\Fhir\Client\ClientInterface;
use Romeldev\Fhir\Client\HTTPMethodEnum;
use Romeldev\Fhir\Client\Request;
use Romeldev\Fhir\Client\Response;
use Romeldev\Fhir\Client\SortDirectionEnum;
use Romeldev\Fhir\Client\UnexpectedResponseCodeException;
use Romeldev\Fhir\Encoding\ResourceParser;
use Romeldev\Fhir\Encoding\SerializeFormatEnum;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRBinary;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAccount;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAdministrableProductDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAdverseEvent;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAllergyIntolerance;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAppointment;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAppointmentResponse;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRArtifactAssessment;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAuditEvent;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBasic;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBiologicallyDerivedProduct;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBiologicallyDerivedProductDispense;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBodyStructure;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRActorDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRCapabilityStatement;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRCompartmentDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRExampleScenario;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRGraphDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRImplementationGuide;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMessageDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRActivityDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRChargeItemDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRCitation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRCodeSystem;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRConceptMap;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRConditionDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREventDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREvidence;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREvidenceReport;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREvidenceVariable;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRLibrary;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRMeasure;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRMedicationKnowledge;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRNamingSystem;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRObservationDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRPlanDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRQuestionnaire;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRSpecimenDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRValueSet;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIROperationDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRRequirements;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRSearchParameter;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRStructureDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRStructureMap;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRSubscriptionTopic;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRTerminologyCapabilities;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRTestPlan;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRTestScript;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCarePlan;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCareTeam;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRChargeItem;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClaim;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClaimResponse;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClinicalImpression;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClinicalUseDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCommunication;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCommunicationRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRComposition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCondition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRConsent;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRContract;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCoverage;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCoverageEligibilityRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCoverageEligibilityResponse;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDetectedIssue;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDevice;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceAssociation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceDispense;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceMetric;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceUsage;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDiagnosticReport;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDocumentReference;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREncounter;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREncounterHistory;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREndpoint;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREnrollmentRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREnrollmentResponse;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREpisodeOfCare;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRExplanationOfBenefit;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRFamilyMemberHistory;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRFlag;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRFormularyItem;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGenomicStudy;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGoal;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGroup;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGuidanceResponse;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRHealthcareService;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImagingSelection;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImagingStudy;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImmunization;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImmunizationEvaluation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImmunizationRecommendation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRIngredient;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInsurancePlan;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInventoryItem;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInventoryReport;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInvoice;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRLinkage;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRList;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRLocation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRManufacturedItemDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMeasureReport;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedication;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationAdministration;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationDispense;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationStatement;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicinalProductDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMessageHeader;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMolecularSequence;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRNutritionIntake;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRNutritionOrder;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRNutritionProduct;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRObservation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIROperationOutcome;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIROrganization;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIROrganizationAffiliation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPackagedProductDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPatient;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPaymentNotice;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPaymentReconciliation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPermission;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPerson;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPractitioner;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPractitionerRole;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRProcedure;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRProvenance;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRQuestionnaireResponse;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRegulatedAuthorization;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRelatedPerson;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRequestOrchestration;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchStudy;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchSubject;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRiskAssessment;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSchedule;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRServiceRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSlot;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSpecimen;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubscription;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubscriptionStatus;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstance;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceDefinition;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceNucleicAcid;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstancePolymer;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceProtein;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceReferenceInformation;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceSourceMaterial;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSupplyDelivery;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSupplyRequest;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRTask;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRTestReport;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRTransport;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRVerificationResult;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRVisionPrescription;
use Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRParameters;
use Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive;

class VersionClient
{
    private const _STATUS_OK = 200;

    protected ClientInterface $_client;
    protected Version $_version;

    /**
     * VersionClient Constructor
     *
     * @param \Romeldev\Fhir\Client\ClientInterface $client
     * @param \Romeldev\Fhir\Versions\R5\Version $version
     */
    public function __construct(ClientInterface $client, Version $version)
    {
        $this->_client = $client;
        $this->_version = $version;
    }

    /**
     * Queries for one or more resources of a given type, returning the raw response fromm the server.
     *
     * @see https://www.hl7.org/fhir/http.html#read
     *
     * @param mixed $resourceType
     * @param null|string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|int $count
     * @param null|string|string $sort May be a string value if your server supports non-standard sorting methods
     * @param null|string $format
     * @param null|array $queryParams
     * @param null|bool $parseResponseHeaders
     * @return \Romeldev\Fhir\Client\Response
     * @param \Romeldev\Fhir\Versions\R5\VersionResourceTypeEnum::* $resourceType
     */
    public function read($resourceType,
                         $resourceID = null,
                         ?int $count = null,
                         $sort = null,
                         ?string $format = null,
                         ?array $queryParams = null,
                         ?bool $parseResponseHeaders = null): Response
    {

        $path = "/{$resourceType->value}";
        if (null !== $resourceID) {
            $resourceID = trim((string)$resourceID);
            if ('' === $resourceID) {
                throw new \InvalidArgumentException('Resource ID must be null or valued.');
            }
            $path .= "/{$resourceID}";
        }
        $req = new Request(
            HTTPMethodEnum::GET,
            $path,
            $count,
            null,
            null,
            $format,
            $sort,
            $this->_version->getFHIRVersion(),
            null,
            null,
            $queryParams,
            $parseResponseHeaders,
        );
        return $this->_client->exec($req);
    }

    /**
     * Create a resource.
     *
     * @see https://www.hl7.org/fhir/http.html#create
     *
     * @param \Romeldev\Fhir\Versions\R5\VersionResourceTypeInterface $resource The resource to update, must have a defined ID.
     * @param null|string $format
     * @param null|array $queryParams Any additional query params to send as part of this request
     * @param null|bool $parseResponseHeaders
     * @return \Romeldev\Fhir\Client\Response
     */
    public function create(VersionResourceTypeInterface $resource,
                           ?string $format = null,
                           ?array $queryParams = null,
                           ?bool $parseResponseHeaders = null): Response
    {
        $req = new Request(
            HTTPMethodEnum::POST,
            "/{$resource->_getFHIRTypeName()}",
            null,
            null,
            null,
            $format,
            null,
            $resource->_getFHIRVersion(),
            $resource,
            $this->_version->getConfig()->getSerializeConfig(),
            $queryParams,
            $parseResponseHeaders,
        );
        return $this->_client->exec($req);
    }

    /**
     * Update or create a specific resource.
     *
     * @see https://www.hl7.org/fhir/http.html#update
     *
     * @param \Romeldev\Fhir\Versions\R5\VersionResourceTypeInterface $resource The resource to update, must have a defined ID.
     * @param null|string $format
     * @param null|array $queryParams Any additional query params to send as part of this request
     * @param null|bool $parseResponseHeaders
     * @return \Romeldev\Fhir\Client\Response
     */
    public function update(VersionResourceTypeInterface $resource,
                           ?string $format = null,
                           ?array $queryParams = null,
                           ?bool $parseResponseHeaders = null): Response
    {
        $req = new Request(
            HTTPMethodEnum::PUT,
            "/{$resource->_getFHIRTypeName()}/{$this->_mustGetResourceID($resource)}",
            null,
            null,
            null,
            $format,
            null,
            $resource->_getFHIRVersion(),
            $resource,
            $this->_version->getConfig()->getSerializeConfig(),
            $queryParams,
            $parseResponseHeaders,
        );
        return $this->_client->exec($req);
    }

    /**
     * Perform a partial update on a resource.
     *
     * @see https://www.hl7.org/fhir/http.html#patch
     *
     * @param \Romeldev\Fhir\Versions\R5\VersionResourceTypeInterface $resource The resource to update, must have a defined ID.
     * @param null|string $format
     * @param null|array $queryParams Any additional query params to send as part of this request
     * @param null|bool $parseResponseHeaders
     * @return \Romeldev\Fhir\Client\Response
     */
    public function patch(VersionResourceTypeInterface $resource,
                           ?string $format = null,
                           ?array $queryParams = null,
                           ?bool $parseResponseHeaders = null): Response
    {
        $req = new Request(
            HTTPMethodEnum::PATCH,
            "/{$resource->_getFHIRTypeName()}/{$this->_mustGetResourceID($resource)}",
            null,
            null,
            null,
            $format,
            null,
            $resource->_getFHIRVersion(),
            $resource,
            $this->_version->getConfig()->getSerializeConfig(),
            $queryParams,
            $parseResponseHeaders,
        );
        return $this->_client->exec($req);
    }

    /**
     * Delete a resource by ID.
     *
     * @see https://www.hl7.org/fhir/http.html#delete
     *
     * @param mixed $resourceType
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID ID of resource to delete.
     * @return \Romeldev\Fhir\Client\Response
     * @param \Romeldev\Fhir\Versions\R5\VersionResourceTypeEnum::* $resourceType
     */
    public function delete($resourceType,
                           $resourceID): Response
    {
        $req = new Request(
            HTTPMethodEnum::DELETE,
            "{$resourceType->value}/{$resourceID}",
        );
        return $this->_client->exec($req);
    }

    /**
     * Delete a specific resource.
     *
     * @see https://www.hl7.org/fhir/http.html#delete
     *
     * @param \Romeldev\Fhir\Versions\R5\VersionResourceTypeInterface $resource Specific resource to delete.
     * @return \Romeldev\Fhir\Client\Response
     */
    public function deleteResource(VersionResourceTypeInterface $resource): Response
    {
        $req = new Request(
            HTTPMethodEnum::DELETE,
            "/{$resource->_getFHIRTypeName()}/{$this->_mustGetResourceID($resource)}",
        );
        return $this->_client->exec($req);
    }

    /**
     * Read one Account resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAccount
     * @throws \Exception
     */
    public function readOneAccount($resourceID,
                                   ?string $format = null): FHIRAccount
    {
        $rc = $this->read(VersionResourceTypeEnum::ACCOUNT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAccount::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAccount::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ActivityDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRActivityDefinition
     * @throws \Exception
     */
    public function readOneActivityDefinition($resourceID,
                                              ?string $format = null): FHIRActivityDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::ACTIVITY_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRActivityDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRActivityDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ActorDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRActorDefinition
     * @throws \Exception
     */
    public function readOneActorDefinition($resourceID,
                                           ?string $format = null): FHIRActorDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::ACTOR_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRActorDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRActorDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one AdministrableProductDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAdministrableProductDefinition
     * @throws \Exception
     */
    public function readOneAdministrableProductDefinition($resourceID,
                                                          ?string $format = null): FHIRAdministrableProductDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::ADMINISTRABLE_PRODUCT_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAdministrableProductDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAdministrableProductDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one AdverseEvent resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAdverseEvent
     * @throws \Exception
     */
    public function readOneAdverseEvent($resourceID,
                                        ?string $format = null): FHIRAdverseEvent
    {
        $rc = $this->read(VersionResourceTypeEnum::ADVERSE_EVENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAdverseEvent::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAdverseEvent::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one AllergyIntolerance resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAllergyIntolerance
     * @throws \Exception
     */
    public function readOneAllergyIntolerance($resourceID,
                                              ?string $format = null): FHIRAllergyIntolerance
    {
        $rc = $this->read(VersionResourceTypeEnum::ALLERGY_INTOLERANCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAllergyIntolerance::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAllergyIntolerance::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Appointment resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAppointment
     * @throws \Exception
     */
    public function readOneAppointment($resourceID,
                                       ?string $format = null): FHIRAppointment
    {
        $rc = $this->read(VersionResourceTypeEnum::APPOINTMENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAppointment::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAppointment::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one AppointmentResponse resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAppointmentResponse
     * @throws \Exception
     */
    public function readOneAppointmentResponse($resourceID,
                                               ?string $format = null): FHIRAppointmentResponse
    {
        $rc = $this->read(VersionResourceTypeEnum::APPOINTMENT_RESPONSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAppointmentResponse::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAppointmentResponse::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ArtifactAssessment resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRArtifactAssessment
     * @throws \Exception
     */
    public function readOneArtifactAssessment($resourceID,
                                              ?string $format = null): FHIRArtifactAssessment
    {
        $rc = $this->read(VersionResourceTypeEnum::ARTIFACT_ASSESSMENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRArtifactAssessment::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRArtifactAssessment::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one AuditEvent resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRAuditEvent
     * @throws \Exception
     */
    public function readOneAuditEvent($resourceID,
                                      ?string $format = null): FHIRAuditEvent
    {
        $rc = $this->read(VersionResourceTypeEnum::AUDIT_EVENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRAuditEvent::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRAuditEvent::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Basic resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBasic
     * @throws \Exception
     */
    public function readOneBasic($resourceID,
                                 ?string $format = null): FHIRBasic
    {
        $rc = $this->read(VersionResourceTypeEnum::BASIC,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRBasic::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRBasic::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Binary resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRBinary
     * @throws \Exception
     */
    public function readOneBinary($resourceID,
                                  ?string $format = null): FHIRBinary
    {
        $rc = $this->read(VersionResourceTypeEnum::BINARY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRBinary::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRBinary::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one BiologicallyDerivedProduct resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBiologicallyDerivedProduct
     * @throws \Exception
     */
    public function readOneBiologicallyDerivedProduct($resourceID,
                                                      ?string $format = null): FHIRBiologicallyDerivedProduct
    {
        $rc = $this->read(VersionResourceTypeEnum::BIOLOGICALLY_DERIVED_PRODUCT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRBiologicallyDerivedProduct::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRBiologicallyDerivedProduct::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one BiologicallyDerivedProductDispense resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBiologicallyDerivedProductDispense
     * @throws \Exception
     */
    public function readOneBiologicallyDerivedProductDispense($resourceID,
                                                              ?string $format = null): FHIRBiologicallyDerivedProductDispense
    {
        $rc = $this->read(VersionResourceTypeEnum::BIOLOGICALLY_DERIVED_PRODUCT_DISPENSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRBiologicallyDerivedProductDispense::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRBiologicallyDerivedProductDispense::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one BodyStructure resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRBodyStructure
     * @throws \Exception
     */
    public function readOneBodyStructure($resourceID,
                                         ?string $format = null): FHIRBodyStructure
    {
        $rc = $this->read(VersionResourceTypeEnum::BODY_STRUCTURE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRBodyStructure::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRBodyStructure::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CanonicalResource resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource
     * @throws \Exception
     */
    public function readOneCanonicalResource($resourceID,
                                             ?string $format = null): FHIRCanonicalResource
    {
        $rc = $this->read(VersionResourceTypeEnum::CANONICAL_RESOURCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCanonicalResource::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCanonicalResource::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CapabilityStatement resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRCapabilityStatement
     * @throws \Exception
     */
    public function readOneCapabilityStatement($resourceID,
                                               ?string $format = null): FHIRCapabilityStatement
    {
        $rc = $this->read(VersionResourceTypeEnum::CAPABILITY_STATEMENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCapabilityStatement::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCapabilityStatement::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CarePlan resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCarePlan
     * @throws \Exception
     */
    public function readOneCarePlan($resourceID,
                                    ?string $format = null): FHIRCarePlan
    {
        $rc = $this->read(VersionResourceTypeEnum::CARE_PLAN,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCarePlan::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCarePlan::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CareTeam resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCareTeam
     * @throws \Exception
     */
    public function readOneCareTeam($resourceID,
                                    ?string $format = null): FHIRCareTeam
    {
        $rc = $this->read(VersionResourceTypeEnum::CARE_TEAM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCareTeam::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCareTeam::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ChargeItem resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRChargeItem
     * @throws \Exception
     */
    public function readOneChargeItem($resourceID,
                                      ?string $format = null): FHIRChargeItem
    {
        $rc = $this->read(VersionResourceTypeEnum::CHARGE_ITEM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRChargeItem::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRChargeItem::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ChargeItemDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRChargeItemDefinition
     * @throws \Exception
     */
    public function readOneChargeItemDefinition($resourceID,
                                                ?string $format = null): FHIRChargeItemDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::CHARGE_ITEM_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRChargeItemDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRChargeItemDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Citation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRCitation
     * @throws \Exception
     */
    public function readOneCitation($resourceID,
                                    ?string $format = null): FHIRCitation
    {
        $rc = $this->read(VersionResourceTypeEnum::CITATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCitation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCitation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Claim resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClaim
     * @throws \Exception
     */
    public function readOneClaim($resourceID,
                                 ?string $format = null): FHIRClaim
    {
        $rc = $this->read(VersionResourceTypeEnum::CLAIM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRClaim::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRClaim::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ClaimResponse resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClaimResponse
     * @throws \Exception
     */
    public function readOneClaimResponse($resourceID,
                                         ?string $format = null): FHIRClaimResponse
    {
        $rc = $this->read(VersionResourceTypeEnum::CLAIM_RESPONSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRClaimResponse::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRClaimResponse::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ClinicalImpression resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClinicalImpression
     * @throws \Exception
     */
    public function readOneClinicalImpression($resourceID,
                                              ?string $format = null): FHIRClinicalImpression
    {
        $rc = $this->read(VersionResourceTypeEnum::CLINICAL_IMPRESSION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRClinicalImpression::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRClinicalImpression::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ClinicalUseDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRClinicalUseDefinition
     * @throws \Exception
     */
    public function readOneClinicalUseDefinition($resourceID,
                                                 ?string $format = null): FHIRClinicalUseDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::CLINICAL_USE_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRClinicalUseDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRClinicalUseDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CodeSystem resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRCodeSystem
     * @throws \Exception
     */
    public function readOneCodeSystem($resourceID,
                                      ?string $format = null): FHIRCodeSystem
    {
        $rc = $this->read(VersionResourceTypeEnum::CODE_SYSTEM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCodeSystem::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCodeSystem::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Communication resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCommunication
     * @throws \Exception
     */
    public function readOneCommunication($resourceID,
                                         ?string $format = null): FHIRCommunication
    {
        $rc = $this->read(VersionResourceTypeEnum::COMMUNICATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCommunication::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCommunication::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CommunicationRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCommunicationRequest
     * @throws \Exception
     */
    public function readOneCommunicationRequest($resourceID,
                                                ?string $format = null): FHIRCommunicationRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::COMMUNICATION_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCommunicationRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCommunicationRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CompartmentDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRCompartmentDefinition
     * @throws \Exception
     */
    public function readOneCompartmentDefinition($resourceID,
                                                 ?string $format = null): FHIRCompartmentDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::COMPARTMENT_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCompartmentDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCompartmentDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Composition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRComposition
     * @throws \Exception
     */
    public function readOneComposition($resourceID,
                                       ?string $format = null): FHIRComposition
    {
        $rc = $this->read(VersionResourceTypeEnum::COMPOSITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRComposition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRComposition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ConceptMap resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRConceptMap
     * @throws \Exception
     */
    public function readOneConceptMap($resourceID,
                                      ?string $format = null): FHIRConceptMap
    {
        $rc = $this->read(VersionResourceTypeEnum::CONCEPT_MAP,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRConceptMap::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRConceptMap::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Condition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCondition
     * @throws \Exception
     */
    public function readOneCondition($resourceID,
                                     ?string $format = null): FHIRCondition
    {
        $rc = $this->read(VersionResourceTypeEnum::CONDITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCondition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCondition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ConditionDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRConditionDefinition
     * @throws \Exception
     */
    public function readOneConditionDefinition($resourceID,
                                               ?string $format = null): FHIRConditionDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::CONDITION_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRConditionDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRConditionDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Consent resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRConsent
     * @throws \Exception
     */
    public function readOneConsent($resourceID,
                                   ?string $format = null): FHIRConsent
    {
        $rc = $this->read(VersionResourceTypeEnum::CONSENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRConsent::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRConsent::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Contract resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRContract
     * @throws \Exception
     */
    public function readOneContract($resourceID,
                                    ?string $format = null): FHIRContract
    {
        $rc = $this->read(VersionResourceTypeEnum::CONTRACT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRContract::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRContract::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Coverage resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCoverage
     * @throws \Exception
     */
    public function readOneCoverage($resourceID,
                                    ?string $format = null): FHIRCoverage
    {
        $rc = $this->read(VersionResourceTypeEnum::COVERAGE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCoverage::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCoverage::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CoverageEligibilityRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCoverageEligibilityRequest
     * @throws \Exception
     */
    public function readOneCoverageEligibilityRequest($resourceID,
                                                      ?string $format = null): FHIRCoverageEligibilityRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::COVERAGE_ELIGIBILITY_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCoverageEligibilityRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCoverageEligibilityRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one CoverageEligibilityResponse resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCoverageEligibilityResponse
     * @throws \Exception
     */
    public function readOneCoverageEligibilityResponse($resourceID,
                                                       ?string $format = null): FHIRCoverageEligibilityResponse
    {
        $rc = $this->read(VersionResourceTypeEnum::COVERAGE_ELIGIBILITY_RESPONSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRCoverageEligibilityResponse::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRCoverageEligibilityResponse::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DetectedIssue resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDetectedIssue
     * @throws \Exception
     */
    public function readOneDetectedIssue($resourceID,
                                         ?string $format = null): FHIRDetectedIssue
    {
        $rc = $this->read(VersionResourceTypeEnum::DETECTED_ISSUE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDetectedIssue::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDetectedIssue::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Device resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDevice
     * @throws \Exception
     */
    public function readOneDevice($resourceID,
                                  ?string $format = null): FHIRDevice
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDevice::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDevice::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DeviceAssociation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceAssociation
     * @throws \Exception
     */
    public function readOneDeviceAssociation($resourceID,
                                             ?string $format = null): FHIRDeviceAssociation
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE_ASSOCIATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDeviceAssociation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDeviceAssociation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DeviceDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceDefinition
     * @throws \Exception
     */
    public function readOneDeviceDefinition($resourceID,
                                            ?string $format = null): FHIRDeviceDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDeviceDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDeviceDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DeviceDispense resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceDispense
     * @throws \Exception
     */
    public function readOneDeviceDispense($resourceID,
                                          ?string $format = null): FHIRDeviceDispense
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE_DISPENSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDeviceDispense::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDeviceDispense::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DeviceMetric resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceMetric
     * @throws \Exception
     */
    public function readOneDeviceMetric($resourceID,
                                        ?string $format = null): FHIRDeviceMetric
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE_METRIC,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDeviceMetric::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDeviceMetric::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DeviceRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceRequest
     * @throws \Exception
     */
    public function readOneDeviceRequest($resourceID,
                                         ?string $format = null): FHIRDeviceRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDeviceRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDeviceRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DeviceUsage resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDeviceUsage
     * @throws \Exception
     */
    public function readOneDeviceUsage($resourceID,
                                       ?string $format = null): FHIRDeviceUsage
    {
        $rc = $this->read(VersionResourceTypeEnum::DEVICE_USAGE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDeviceUsage::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDeviceUsage::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DiagnosticReport resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDiagnosticReport
     * @throws \Exception
     */
    public function readOneDiagnosticReport($resourceID,
                                            ?string $format = null): FHIRDiagnosticReport
    {
        $rc = $this->read(VersionResourceTypeEnum::DIAGNOSTIC_REPORT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDiagnosticReport::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDiagnosticReport::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one DocumentReference resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRDocumentReference
     * @throws \Exception
     */
    public function readOneDocumentReference($resourceID,
                                             ?string $format = null): FHIRDocumentReference
    {
        $rc = $this->read(VersionResourceTypeEnum::DOCUMENT_REFERENCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRDocumentReference::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRDocumentReference::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Encounter resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREncounter
     * @throws \Exception
     */
    public function readOneEncounter($resourceID,
                                     ?string $format = null): FHIREncounter
    {
        $rc = $this->read(VersionResourceTypeEnum::ENCOUNTER,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREncounter::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREncounter::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EncounterHistory resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREncounterHistory
     * @throws \Exception
     */
    public function readOneEncounterHistory($resourceID,
                                            ?string $format = null): FHIREncounterHistory
    {
        $rc = $this->read(VersionResourceTypeEnum::ENCOUNTER_HISTORY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREncounterHistory::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREncounterHistory::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Endpoint resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREndpoint
     * @throws \Exception
     */
    public function readOneEndpoint($resourceID,
                                    ?string $format = null): FHIREndpoint
    {
        $rc = $this->read(VersionResourceTypeEnum::ENDPOINT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREndpoint::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREndpoint::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EnrollmentRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREnrollmentRequest
     * @throws \Exception
     */
    public function readOneEnrollmentRequest($resourceID,
                                             ?string $format = null): FHIREnrollmentRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::ENROLLMENT_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREnrollmentRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREnrollmentRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EnrollmentResponse resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREnrollmentResponse
     * @throws \Exception
     */
    public function readOneEnrollmentResponse($resourceID,
                                              ?string $format = null): FHIREnrollmentResponse
    {
        $rc = $this->read(VersionResourceTypeEnum::ENROLLMENT_RESPONSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREnrollmentResponse::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREnrollmentResponse::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EpisodeOfCare resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIREpisodeOfCare
     * @throws \Exception
     */
    public function readOneEpisodeOfCare($resourceID,
                                         ?string $format = null): FHIREpisodeOfCare
    {
        $rc = $this->read(VersionResourceTypeEnum::EPISODE_OF_CARE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREpisodeOfCare::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREpisodeOfCare::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EventDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREventDefinition
     * @throws \Exception
     */
    public function readOneEventDefinition($resourceID,
                                           ?string $format = null): FHIREventDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::EVENT_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREventDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREventDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Evidence resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREvidence
     * @throws \Exception
     */
    public function readOneEvidence($resourceID,
                                    ?string $format = null): FHIREvidence
    {
        $rc = $this->read(VersionResourceTypeEnum::EVIDENCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREvidence::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREvidence::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EvidenceReport resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREvidenceReport
     * @throws \Exception
     */
    public function readOneEvidenceReport($resourceID,
                                          ?string $format = null): FHIREvidenceReport
    {
        $rc = $this->read(VersionResourceTypeEnum::EVIDENCE_REPORT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREvidenceReport::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREvidenceReport::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one EvidenceVariable resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIREvidenceVariable
     * @throws \Exception
     */
    public function readOneEvidenceVariable($resourceID,
                                            ?string $format = null): FHIREvidenceVariable
    {
        $rc = $this->read(VersionResourceTypeEnum::EVIDENCE_VARIABLE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIREvidenceVariable::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIREvidenceVariable::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ExampleScenario resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRExampleScenario
     * @throws \Exception
     */
    public function readOneExampleScenario($resourceID,
                                           ?string $format = null): FHIRExampleScenario
    {
        $rc = $this->read(VersionResourceTypeEnum::EXAMPLE_SCENARIO,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRExampleScenario::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRExampleScenario::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ExplanationOfBenefit resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRExplanationOfBenefit
     * @throws \Exception
     */
    public function readOneExplanationOfBenefit($resourceID,
                                                ?string $format = null): FHIRExplanationOfBenefit
    {
        $rc = $this->read(VersionResourceTypeEnum::EXPLANATION_OF_BENEFIT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRExplanationOfBenefit::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRExplanationOfBenefit::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one FamilyMemberHistory resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRFamilyMemberHistory
     * @throws \Exception
     */
    public function readOneFamilyMemberHistory($resourceID,
                                               ?string $format = null): FHIRFamilyMemberHistory
    {
        $rc = $this->read(VersionResourceTypeEnum::FAMILY_MEMBER_HISTORY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRFamilyMemberHistory::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRFamilyMemberHistory::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Flag resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRFlag
     * @throws \Exception
     */
    public function readOneFlag($resourceID,
                                ?string $format = null): FHIRFlag
    {
        $rc = $this->read(VersionResourceTypeEnum::FLAG,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRFlag::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRFlag::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one FormularyItem resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRFormularyItem
     * @throws \Exception
     */
    public function readOneFormularyItem($resourceID,
                                         ?string $format = null): FHIRFormularyItem
    {
        $rc = $this->read(VersionResourceTypeEnum::FORMULARY_ITEM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRFormularyItem::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRFormularyItem::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one GenomicStudy resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGenomicStudy
     * @throws \Exception
     */
    public function readOneGenomicStudy($resourceID,
                                        ?string $format = null): FHIRGenomicStudy
    {
        $rc = $this->read(VersionResourceTypeEnum::GENOMIC_STUDY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRGenomicStudy::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRGenomicStudy::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Goal resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGoal
     * @throws \Exception
     */
    public function readOneGoal($resourceID,
                                ?string $format = null): FHIRGoal
    {
        $rc = $this->read(VersionResourceTypeEnum::GOAL,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRGoal::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRGoal::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one GraphDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRGraphDefinition
     * @throws \Exception
     */
    public function readOneGraphDefinition($resourceID,
                                           ?string $format = null): FHIRGraphDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::GRAPH_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRGraphDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRGraphDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Group resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGroup
     * @throws \Exception
     */
    public function readOneGroup($resourceID,
                                 ?string $format = null): FHIRGroup
    {
        $rc = $this->read(VersionResourceTypeEnum::GROUP,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRGroup::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRGroup::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one GuidanceResponse resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRGuidanceResponse
     * @throws \Exception
     */
    public function readOneGuidanceResponse($resourceID,
                                            ?string $format = null): FHIRGuidanceResponse
    {
        $rc = $this->read(VersionResourceTypeEnum::GUIDANCE_RESPONSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRGuidanceResponse::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRGuidanceResponse::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one HealthcareService resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRHealthcareService
     * @throws \Exception
     */
    public function readOneHealthcareService($resourceID,
                                             ?string $format = null): FHIRHealthcareService
    {
        $rc = $this->read(VersionResourceTypeEnum::HEALTHCARE_SERVICE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRHealthcareService::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRHealthcareService::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ImagingSelection resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImagingSelection
     * @throws \Exception
     */
    public function readOneImagingSelection($resourceID,
                                            ?string $format = null): FHIRImagingSelection
    {
        $rc = $this->read(VersionResourceTypeEnum::IMAGING_SELECTION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRImagingSelection::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRImagingSelection::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ImagingStudy resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImagingStudy
     * @throws \Exception
     */
    public function readOneImagingStudy($resourceID,
                                        ?string $format = null): FHIRImagingStudy
    {
        $rc = $this->read(VersionResourceTypeEnum::IMAGING_STUDY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRImagingStudy::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRImagingStudy::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Immunization resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImmunization
     * @throws \Exception
     */
    public function readOneImmunization($resourceID,
                                        ?string $format = null): FHIRImmunization
    {
        $rc = $this->read(VersionResourceTypeEnum::IMMUNIZATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRImmunization::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRImmunization::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ImmunizationEvaluation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImmunizationEvaluation
     * @throws \Exception
     */
    public function readOneImmunizationEvaluation($resourceID,
                                                  ?string $format = null): FHIRImmunizationEvaluation
    {
        $rc = $this->read(VersionResourceTypeEnum::IMMUNIZATION_EVALUATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRImmunizationEvaluation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRImmunizationEvaluation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ImmunizationRecommendation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRImmunizationRecommendation
     * @throws \Exception
     */
    public function readOneImmunizationRecommendation($resourceID,
                                                      ?string $format = null): FHIRImmunizationRecommendation
    {
        $rc = $this->read(VersionResourceTypeEnum::IMMUNIZATION_RECOMMENDATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRImmunizationRecommendation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRImmunizationRecommendation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ImplementationGuide resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRImplementationGuide
     * @throws \Exception
     */
    public function readOneImplementationGuide($resourceID,
                                               ?string $format = null): FHIRImplementationGuide
    {
        $rc = $this->read(VersionResourceTypeEnum::IMPLEMENTATION_GUIDE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRImplementationGuide::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRImplementationGuide::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Ingredient resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRIngredient
     * @throws \Exception
     */
    public function readOneIngredient($resourceID,
                                      ?string $format = null): FHIRIngredient
    {
        $rc = $this->read(VersionResourceTypeEnum::INGREDIENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRIngredient::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRIngredient::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one InsurancePlan resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInsurancePlan
     * @throws \Exception
     */
    public function readOneInsurancePlan($resourceID,
                                         ?string $format = null): FHIRInsurancePlan
    {
        $rc = $this->read(VersionResourceTypeEnum::INSURANCE_PLAN,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRInsurancePlan::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRInsurancePlan::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one InventoryItem resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInventoryItem
     * @throws \Exception
     */
    public function readOneInventoryItem($resourceID,
                                         ?string $format = null): FHIRInventoryItem
    {
        $rc = $this->read(VersionResourceTypeEnum::INVENTORY_ITEM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRInventoryItem::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRInventoryItem::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one InventoryReport resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInventoryReport
     * @throws \Exception
     */
    public function readOneInventoryReport($resourceID,
                                           ?string $format = null): FHIRInventoryReport
    {
        $rc = $this->read(VersionResourceTypeEnum::INVENTORY_REPORT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRInventoryReport::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRInventoryReport::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Invoice resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRInvoice
     * @throws \Exception
     */
    public function readOneInvoice($resourceID,
                                   ?string $format = null): FHIRInvoice
    {
        $rc = $this->read(VersionResourceTypeEnum::INVOICE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRInvoice::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRInvoice::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Library resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRLibrary
     * @throws \Exception
     */
    public function readOneLibrary($resourceID,
                                   ?string $format = null): FHIRLibrary
    {
        $rc = $this->read(VersionResourceTypeEnum::LIBRARY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRLibrary::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRLibrary::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Linkage resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRLinkage
     * @throws \Exception
     */
    public function readOneLinkage($resourceID,
                                   ?string $format = null): FHIRLinkage
    {
        $rc = $this->read(VersionResourceTypeEnum::LINKAGE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRLinkage::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRLinkage::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one List resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRList
     * @throws \Exception
     */
    public function readOneList($resourceID,
                                ?string $format = null): FHIRList
    {
        $rc = $this->read(VersionResourceTypeEnum::LIST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRList::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRList::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Location resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRLocation
     * @throws \Exception
     */
    public function readOneLocation($resourceID,
                                    ?string $format = null): FHIRLocation
    {
        $rc = $this->read(VersionResourceTypeEnum::LOCATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRLocation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRLocation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ManufacturedItemDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRManufacturedItemDefinition
     * @throws \Exception
     */
    public function readOneManufacturedItemDefinition($resourceID,
                                                      ?string $format = null): FHIRManufacturedItemDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::MANUFACTURED_ITEM_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRManufacturedItemDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRManufacturedItemDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Measure resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRMeasure
     * @throws \Exception
     */
    public function readOneMeasure($resourceID,
                                   ?string $format = null): FHIRMeasure
    {
        $rc = $this->read(VersionResourceTypeEnum::MEASURE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMeasure::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMeasure::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MeasureReport resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMeasureReport
     * @throws \Exception
     */
    public function readOneMeasureReport($resourceID,
                                         ?string $format = null): FHIRMeasureReport
    {
        $rc = $this->read(VersionResourceTypeEnum::MEASURE_REPORT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMeasureReport::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMeasureReport::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Medication resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedication
     * @throws \Exception
     */
    public function readOneMedication($resourceID,
                                      ?string $format = null): FHIRMedication
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedication::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedication::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MedicationAdministration resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationAdministration
     * @throws \Exception
     */
    public function readOneMedicationAdministration($resourceID,
                                                    ?string $format = null): FHIRMedicationAdministration
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICATION_ADMINISTRATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedicationAdministration::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedicationAdministration::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MedicationDispense resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationDispense
     * @throws \Exception
     */
    public function readOneMedicationDispense($resourceID,
                                              ?string $format = null): FHIRMedicationDispense
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICATION_DISPENSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedicationDispense::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedicationDispense::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MedicationKnowledge resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRMedicationKnowledge
     * @throws \Exception
     */
    public function readOneMedicationKnowledge($resourceID,
                                               ?string $format = null): FHIRMedicationKnowledge
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICATION_KNOWLEDGE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedicationKnowledge::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedicationKnowledge::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MedicationRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationRequest
     * @throws \Exception
     */
    public function readOneMedicationRequest($resourceID,
                                             ?string $format = null): FHIRMedicationRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICATION_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedicationRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedicationRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MedicationStatement resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicationStatement
     * @throws \Exception
     */
    public function readOneMedicationStatement($resourceID,
                                               ?string $format = null): FHIRMedicationStatement
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICATION_STATEMENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedicationStatement::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedicationStatement::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MedicinalProductDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMedicinalProductDefinition
     * @throws \Exception
     */
    public function readOneMedicinalProductDefinition($resourceID,
                                                      ?string $format = null): FHIRMedicinalProductDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::MEDICINAL_PRODUCT_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMedicinalProductDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMedicinalProductDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MessageDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMessageDefinition
     * @throws \Exception
     */
    public function readOneMessageDefinition($resourceID,
                                             ?string $format = null): FHIRMessageDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::MESSAGE_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMessageDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMessageDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MessageHeader resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMessageHeader
     * @throws \Exception
     */
    public function readOneMessageHeader($resourceID,
                                         ?string $format = null): FHIRMessageHeader
    {
        $rc = $this->read(VersionResourceTypeEnum::MESSAGE_HEADER,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMessageHeader::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMessageHeader::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MetadataResource resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource
     * @throws \Exception
     */
    public function readOneMetadataResource($resourceID,
                                            ?string $format = null): FHIRMetadataResource
    {
        $rc = $this->read(VersionResourceTypeEnum::METADATA_RESOURCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMetadataResource::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMetadataResource::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one MolecularSequence resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRMolecularSequence
     * @throws \Exception
     */
    public function readOneMolecularSequence($resourceID,
                                             ?string $format = null): FHIRMolecularSequence
    {
        $rc = $this->read(VersionResourceTypeEnum::MOLECULAR_SEQUENCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRMolecularSequence::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRMolecularSequence::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one NamingSystem resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRNamingSystem
     * @throws \Exception
     */
    public function readOneNamingSystem($resourceID,
                                        ?string $format = null): FHIRNamingSystem
    {
        $rc = $this->read(VersionResourceTypeEnum::NAMING_SYSTEM,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRNamingSystem::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRNamingSystem::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one NutritionIntake resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRNutritionIntake
     * @throws \Exception
     */
    public function readOneNutritionIntake($resourceID,
                                           ?string $format = null): FHIRNutritionIntake
    {
        $rc = $this->read(VersionResourceTypeEnum::NUTRITION_INTAKE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRNutritionIntake::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRNutritionIntake::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one NutritionOrder resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRNutritionOrder
     * @throws \Exception
     */
    public function readOneNutritionOrder($resourceID,
                                          ?string $format = null): FHIRNutritionOrder
    {
        $rc = $this->read(VersionResourceTypeEnum::NUTRITION_ORDER,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRNutritionOrder::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRNutritionOrder::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one NutritionProduct resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRNutritionProduct
     * @throws \Exception
     */
    public function readOneNutritionProduct($resourceID,
                                            ?string $format = null): FHIRNutritionProduct
    {
        $rc = $this->read(VersionResourceTypeEnum::NUTRITION_PRODUCT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRNutritionProduct::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRNutritionProduct::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Observation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRObservation
     * @throws \Exception
     */
    public function readOneObservation($resourceID,
                                       ?string $format = null): FHIRObservation
    {
        $rc = $this->read(VersionResourceTypeEnum::OBSERVATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRObservation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRObservation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ObservationDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRObservationDefinition
     * @throws \Exception
     */
    public function readOneObservationDefinition($resourceID,
                                                 ?string $format = null): FHIRObservationDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::OBSERVATION_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRObservationDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRObservationDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one OperationDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIROperationDefinition
     * @throws \Exception
     */
    public function readOneOperationDefinition($resourceID,
                                               ?string $format = null): FHIROperationDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::OPERATION_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIROperationDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIROperationDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one OperationOutcome resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIROperationOutcome
     * @throws \Exception
     */
    public function readOneOperationOutcome($resourceID,
                                            ?string $format = null): FHIROperationOutcome
    {
        $rc = $this->read(VersionResourceTypeEnum::OPERATION_OUTCOME,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIROperationOutcome::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIROperationOutcome::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Organization resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIROrganization
     * @throws \Exception
     */
    public function readOneOrganization($resourceID,
                                        ?string $format = null): FHIROrganization
    {
        $rc = $this->read(VersionResourceTypeEnum::ORGANIZATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIROrganization::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIROrganization::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one OrganizationAffiliation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIROrganizationAffiliation
     * @throws \Exception
     */
    public function readOneOrganizationAffiliation($resourceID,
                                                   ?string $format = null): FHIROrganizationAffiliation
    {
        $rc = $this->read(VersionResourceTypeEnum::ORGANIZATION_AFFILIATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIROrganizationAffiliation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIROrganizationAffiliation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one PackagedProductDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPackagedProductDefinition
     * @throws \Exception
     */
    public function readOnePackagedProductDefinition($resourceID,
                                                     ?string $format = null): FHIRPackagedProductDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::PACKAGED_PRODUCT_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPackagedProductDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPackagedProductDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Parameters resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRParameters
     * @throws \Exception
     */
    public function readOneParameters($resourceID,
                                      ?string $format = null): FHIRParameters
    {
        $rc = $this->read(VersionResourceTypeEnum::PARAMETERS,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRParameters::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRParameters::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Patient resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPatient
     * @throws \Exception
     */
    public function readOnePatient($resourceID,
                                   ?string $format = null): FHIRPatient
    {
        $rc = $this->read(VersionResourceTypeEnum::PATIENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPatient::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPatient::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one PaymentNotice resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPaymentNotice
     * @throws \Exception
     */
    public function readOnePaymentNotice($resourceID,
                                         ?string $format = null): FHIRPaymentNotice
    {
        $rc = $this->read(VersionResourceTypeEnum::PAYMENT_NOTICE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPaymentNotice::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPaymentNotice::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one PaymentReconciliation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPaymentReconciliation
     * @throws \Exception
     */
    public function readOnePaymentReconciliation($resourceID,
                                                 ?string $format = null): FHIRPaymentReconciliation
    {
        $rc = $this->read(VersionResourceTypeEnum::PAYMENT_RECONCILIATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPaymentReconciliation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPaymentReconciliation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Permission resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPermission
     * @throws \Exception
     */
    public function readOnePermission($resourceID,
                                      ?string $format = null): FHIRPermission
    {
        $rc = $this->read(VersionResourceTypeEnum::PERMISSION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPermission::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPermission::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Person resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPerson
     * @throws \Exception
     */
    public function readOnePerson($resourceID,
                                  ?string $format = null): FHIRPerson
    {
        $rc = $this->read(VersionResourceTypeEnum::PERSON,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPerson::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPerson::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one PlanDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRPlanDefinition
     * @throws \Exception
     */
    public function readOnePlanDefinition($resourceID,
                                          ?string $format = null): FHIRPlanDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::PLAN_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPlanDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPlanDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Practitioner resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPractitioner
     * @throws \Exception
     */
    public function readOnePractitioner($resourceID,
                                        ?string $format = null): FHIRPractitioner
    {
        $rc = $this->read(VersionResourceTypeEnum::PRACTITIONER,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPractitioner::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPractitioner::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one PractitionerRole resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRPractitionerRole
     * @throws \Exception
     */
    public function readOnePractitionerRole($resourceID,
                                            ?string $format = null): FHIRPractitionerRole
    {
        $rc = $this->read(VersionResourceTypeEnum::PRACTITIONER_ROLE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRPractitionerRole::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRPractitionerRole::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Procedure resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRProcedure
     * @throws \Exception
     */
    public function readOneProcedure($resourceID,
                                     ?string $format = null): FHIRProcedure
    {
        $rc = $this->read(VersionResourceTypeEnum::PROCEDURE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRProcedure::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRProcedure::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Provenance resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRProvenance
     * @throws \Exception
     */
    public function readOneProvenance($resourceID,
                                      ?string $format = null): FHIRProvenance
    {
        $rc = $this->read(VersionResourceTypeEnum::PROVENANCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRProvenance::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRProvenance::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Questionnaire resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRQuestionnaire
     * @throws \Exception
     */
    public function readOneQuestionnaire($resourceID,
                                         ?string $format = null): FHIRQuestionnaire
    {
        $rc = $this->read(VersionResourceTypeEnum::QUESTIONNAIRE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRQuestionnaire::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRQuestionnaire::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one QuestionnaireResponse resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRQuestionnaireResponse
     * @throws \Exception
     */
    public function readOneQuestionnaireResponse($resourceID,
                                                 ?string $format = null): FHIRQuestionnaireResponse
    {
        $rc = $this->read(VersionResourceTypeEnum::QUESTIONNAIRE_RESPONSE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRQuestionnaireResponse::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRQuestionnaireResponse::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one RegulatedAuthorization resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRegulatedAuthorization
     * @throws \Exception
     */
    public function readOneRegulatedAuthorization($resourceID,
                                                  ?string $format = null): FHIRRegulatedAuthorization
    {
        $rc = $this->read(VersionResourceTypeEnum::REGULATED_AUTHORIZATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRRegulatedAuthorization::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRRegulatedAuthorization::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one RelatedPerson resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRelatedPerson
     * @throws \Exception
     */
    public function readOneRelatedPerson($resourceID,
                                         ?string $format = null): FHIRRelatedPerson
    {
        $rc = $this->read(VersionResourceTypeEnum::RELATED_PERSON,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRRelatedPerson::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRRelatedPerson::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one RequestOrchestration resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRequestOrchestration
     * @throws \Exception
     */
    public function readOneRequestOrchestration($resourceID,
                                                ?string $format = null): FHIRRequestOrchestration
    {
        $rc = $this->read(VersionResourceTypeEnum::REQUEST_ORCHESTRATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRRequestOrchestration::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRRequestOrchestration::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Requirements resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRRequirements
     * @throws \Exception
     */
    public function readOneRequirements($resourceID,
                                        ?string $format = null): FHIRRequirements
    {
        $rc = $this->read(VersionResourceTypeEnum::REQUIREMENTS,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRRequirements::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRRequirements::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ResearchStudy resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchStudy
     * @throws \Exception
     */
    public function readOneResearchStudy($resourceID,
                                         ?string $format = null): FHIRResearchStudy
    {
        $rc = $this->read(VersionResourceTypeEnum::RESEARCH_STUDY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRResearchStudy::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRResearchStudy::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ResearchSubject resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRResearchSubject
     * @throws \Exception
     */
    public function readOneResearchSubject($resourceID,
                                           ?string $format = null): FHIRResearchSubject
    {
        $rc = $this->read(VersionResourceTypeEnum::RESEARCH_SUBJECT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRResearchSubject::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRResearchSubject::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one RiskAssessment resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRRiskAssessment
     * @throws \Exception
     */
    public function readOneRiskAssessment($resourceID,
                                          ?string $format = null): FHIRRiskAssessment
    {
        $rc = $this->read(VersionResourceTypeEnum::RISK_ASSESSMENT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRRiskAssessment::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRRiskAssessment::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Schedule resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSchedule
     * @throws \Exception
     */
    public function readOneSchedule($resourceID,
                                    ?string $format = null): FHIRSchedule
    {
        $rc = $this->read(VersionResourceTypeEnum::SCHEDULE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSchedule::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSchedule::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SearchParameter resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRSearchParameter
     * @throws \Exception
     */
    public function readOneSearchParameter($resourceID,
                                           ?string $format = null): FHIRSearchParameter
    {
        $rc = $this->read(VersionResourceTypeEnum::SEARCH_PARAMETER,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSearchParameter::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSearchParameter::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ServiceRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRServiceRequest
     * @throws \Exception
     */
    public function readOneServiceRequest($resourceID,
                                          ?string $format = null): FHIRServiceRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::SERVICE_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRServiceRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRServiceRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Slot resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSlot
     * @throws \Exception
     */
    public function readOneSlot($resourceID,
                                ?string $format = null): FHIRSlot
    {
        $rc = $this->read(VersionResourceTypeEnum::SLOT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSlot::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSlot::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Specimen resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSpecimen
     * @throws \Exception
     */
    public function readOneSpecimen($resourceID,
                                    ?string $format = null): FHIRSpecimen
    {
        $rc = $this->read(VersionResourceTypeEnum::SPECIMEN,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSpecimen::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSpecimen::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SpecimenDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRSpecimenDefinition
     * @throws \Exception
     */
    public function readOneSpecimenDefinition($resourceID,
                                              ?string $format = null): FHIRSpecimenDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::SPECIMEN_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSpecimenDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSpecimenDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one StructureDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRStructureDefinition
     * @throws \Exception
     */
    public function readOneStructureDefinition($resourceID,
                                               ?string $format = null): FHIRStructureDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::STRUCTURE_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRStructureDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRStructureDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one StructureMap resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRStructureMap
     * @throws \Exception
     */
    public function readOneStructureMap($resourceID,
                                        ?string $format = null): FHIRStructureMap
    {
        $rc = $this->read(VersionResourceTypeEnum::STRUCTURE_MAP,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRStructureMap::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRStructureMap::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Subscription resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubscription
     * @throws \Exception
     */
    public function readOneSubscription($resourceID,
                                        ?string $format = null): FHIRSubscription
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSCRIPTION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubscription::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubscription::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubscriptionStatus resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubscriptionStatus
     * @throws \Exception
     */
    public function readOneSubscriptionStatus($resourceID,
                                              ?string $format = null): FHIRSubscriptionStatus
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSCRIPTION_STATUS,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubscriptionStatus::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubscriptionStatus::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubscriptionTopic resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRSubscriptionTopic
     * @throws \Exception
     */
    public function readOneSubscriptionTopic($resourceID,
                                             ?string $format = null): FHIRSubscriptionTopic
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSCRIPTION_TOPIC,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubscriptionTopic::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubscriptionTopic::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Substance resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstance
     * @throws \Exception
     */
    public function readOneSubstance($resourceID,
                                     ?string $format = null): FHIRSubstance
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstance::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstance::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubstanceDefinition resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceDefinition
     * @throws \Exception
     */
    public function readOneSubstanceDefinition($resourceID,
                                               ?string $format = null): FHIRSubstanceDefinition
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE_DEFINITION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstanceDefinition::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstanceDefinition::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubstanceNucleicAcid resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceNucleicAcid
     * @throws \Exception
     */
    public function readOneSubstanceNucleicAcid($resourceID,
                                                ?string $format = null): FHIRSubstanceNucleicAcid
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE_NUCLEIC_ACID,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstanceNucleicAcid::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstanceNucleicAcid::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubstancePolymer resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstancePolymer
     * @throws \Exception
     */
    public function readOneSubstancePolymer($resourceID,
                                            ?string $format = null): FHIRSubstancePolymer
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE_POLYMER,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstancePolymer::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstancePolymer::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubstanceProtein resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceProtein
     * @throws \Exception
     */
    public function readOneSubstanceProtein($resourceID,
                                            ?string $format = null): FHIRSubstanceProtein
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE_PROTEIN,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstanceProtein::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstanceProtein::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubstanceReferenceInformation resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceReferenceInformation
     * @throws \Exception
     */
    public function readOneSubstanceReferenceInformation($resourceID,
                                                         ?string $format = null): FHIRSubstanceReferenceInformation
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE_REFERENCE_INFORMATION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstanceReferenceInformation::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstanceReferenceInformation::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SubstanceSourceMaterial resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSubstanceSourceMaterial
     * @throws \Exception
     */
    public function readOneSubstanceSourceMaterial($resourceID,
                                                   ?string $format = null): FHIRSubstanceSourceMaterial
    {
        $rc = $this->read(VersionResourceTypeEnum::SUBSTANCE_SOURCE_MATERIAL,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSubstanceSourceMaterial::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSubstanceSourceMaterial::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SupplyDelivery resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSupplyDelivery
     * @throws \Exception
     */
    public function readOneSupplyDelivery($resourceID,
                                          ?string $format = null): FHIRSupplyDelivery
    {
        $rc = $this->read(VersionResourceTypeEnum::SUPPLY_DELIVERY,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSupplyDelivery::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSupplyDelivery::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one SupplyRequest resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRSupplyRequest
     * @throws \Exception
     */
    public function readOneSupplyRequest($resourceID,
                                         ?string $format = null): FHIRSupplyRequest
    {
        $rc = $this->read(VersionResourceTypeEnum::SUPPLY_REQUEST,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRSupplyRequest::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRSupplyRequest::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Task resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRTask
     * @throws \Exception
     */
    public function readOneTask($resourceID,
                                ?string $format = null): FHIRTask
    {
        $rc = $this->read(VersionResourceTypeEnum::TASK,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRTask::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRTask::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one TerminologyCapabilities resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRTerminologyCapabilities
     * @throws \Exception
     */
    public function readOneTerminologyCapabilities($resourceID,
                                                   ?string $format = null): FHIRTerminologyCapabilities
    {
        $rc = $this->read(VersionResourceTypeEnum::TERMINOLOGY_CAPABILITIES,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRTerminologyCapabilities::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRTerminologyCapabilities::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one TestPlan resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRTestPlan
     * @throws \Exception
     */
    public function readOneTestPlan($resourceID,
                                    ?string $format = null): FHIRTestPlan
    {
        $rc = $this->read(VersionResourceTypeEnum::TEST_PLAN,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRTestPlan::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRTestPlan::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one TestReport resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRTestReport
     * @throws \Exception
     */
    public function readOneTestReport($resourceID,
                                      ?string $format = null): FHIRTestReport
    {
        $rc = $this->read(VersionResourceTypeEnum::TEST_REPORT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRTestReport::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRTestReport::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one TestScript resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRTestScript
     * @throws \Exception
     */
    public function readOneTestScript($resourceID,
                                      ?string $format = null): FHIRTestScript
    {
        $rc = $this->read(VersionResourceTypeEnum::TEST_SCRIPT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRTestScript::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRTestScript::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one Transport resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRTransport
     * @throws \Exception
     */
    public function readOneTransport($resourceID,
                                     ?string $format = null): FHIRTransport
    {
        $rc = $this->read(VersionResourceTypeEnum::TRANSPORT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRTransport::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRTransport::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one ValueSet resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRCanonicalResource\FHIRMetadataResource\FHIRValueSet
     * @throws \Exception
     */
    public function readOneValueSet($resourceID,
                                    ?string $format = null): FHIRValueSet
    {
        $rc = $this->read(VersionResourceTypeEnum::VALUE_SET,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRValueSet::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRValueSet::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one VerificationResult resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRVerificationResult
     * @throws \Exception
     */
    public function readOneVerificationResult($resourceID,
                                              ?string $format = null): FHIRVerificationResult
    {
        $rc = $this->read(VersionResourceTypeEnum::VERIFICATION_RESULT,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRVerificationResult::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRVerificationResult::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    /**
     * Read one VisionPrescription resource.
     *
     * @param string|\Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRElement\FHIRId|\Romeldev\Fhir\Versions\R5\Types\FHIRIdPrimitive $resourceID
     * @param null|string $format
     * @return \Romeldev\Fhir\Versions\R5\Types\FHIRBase\FHIRResource\FHIRDomainResource\FHIRVisionPrescription
     * @throws \Exception
     */
    public function readOneVisionPrescription($resourceID,
                                              ?string $format = null): FHIRVisionPrescription
    {
        $rc = $this->read(VersionResourceTypeEnum::VISION_PRESCRIPTION,
                          $resourceID,
                          null,
                          null,
                          $format);
        $this->_requireOK($rc);
        switch ($format) {
            case SerializeFormatEnum::JSON:
                return FHIRVisionPrescription::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return FHIRVisionPrescription::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
        }
    }

    protected function _requireOK(Response $rc): void
    {
        if (isset($rc->err)) {
            throw new ClientErrorException($rc);
        }
        if (!isset($rc->code) || self::_STATUS_OK !== $rc->code) {
            throw new UnexpectedResponseCodeException($rc, self::_STATUS_OK);
        }
    }

    /**
     * @param mixed $resourceType
     */
    protected function _parseResponse($resourceType,
                                     Response $rc): VersionResourceTypeInterface
    {
        /** @var \Romeldev\Fhir\Versions\R5\VersionResourceTypeInterface $class */
        $class = $this->_version->getTypeMap()::getTypeClassname($resourceType->name);
        switch ($rc->getResponseFormat()) {
            case SerializeFormatEnum::JSON:
                return $class::jsonUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case SerializeFormatEnum::XML:
                return $class::xmlUnserialize(
                    $rc->resp,
                    $this->_version->getConfig()->getUnserializeConfig(),
                );
            case null:
                return ResourceParser::parse($this->_version, $rc->resp);
        }
    }

    protected function _mustGetResourceID(VersionResourceTypeInterface $resource): string
    {
        $id = ($nullsafeVariable1 = $resource->getId()) ? $nullsafeVariable1->_getValueAsString() : null;
        if (null === $id || '' === $id) {
            throw new \DomainException(sprintf(
                'Cannot update resource of type "%s" as its ID is undefined or empty',
                $resource->_getFHIRTypeName(),
            ));
        }
        return $id;
    }
}
