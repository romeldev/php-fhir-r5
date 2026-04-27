<?php

namespace Tests\Romeldev\Fhir\Validation;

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

use Romeldev\Fhir\Validation\Rules\MaxOccursRule;
use Romeldev\Fhir\Validation\Rules\MinOccursRule;
use Romeldev\Fhir\Validation\Rules\ValueMaxLengthRule;
use Romeldev\Fhir\Validation\Rules\ValueMinLengthRule;
use Romeldev\Fhir\Validation\Rules\ValueOneOfRule;
use Romeldev\Fhir\Validation\Rules\ValuePatternMatchRule;
use Tests\Romeldev\Fhir\Mock\MockElementType;
use Tests\Romeldev\Fhir\Mock\MockPrimitiveContainerType;
use Tests\Romeldev\Fhir\Mock\MockResourceType;
use Tests\Romeldev\Fhir\Mock\MockStringPrimitiveType;
use PHPUnit\Framework\TestCase;

class TypeValidationsTraitTest extends TestCase
{
    public function testCanSetValidationRules()
    {
        $valueRules = [ValuePatternMatchRule::NAME => '/^[a-z-]+$/'];
        $type = new MockStringPrimitiveType();
        $type->_setFieldValidationRules('value', $valueRules);
        $rules = $type->_getCombinedValidationRules();
        $this->assertCount(1, $rules, var_export($rules, true));
        $this->assertArrayHasKey('value', $rules);
        $this->assertEquals($valueRules, $rules['value'] ?? []);
        $this->assertArrayHasKey(ValuePatternMatchRule::NAME, $rules['value'] ?? []);
    }

    function testCanValidateSimpleTypeNoErrors()
    {
        $type = new MockStringPrimitiveType('mock-string-primitive', 'ye-p', ['value' => [ValuePatternMatchRule::NAME => '/^[a-z-]+$/']]);
        $errs = $type->_getValidationErrors();
        $this->assertCount(0, $errs, var_export($errs, true));
    }

    function testCanValidateSimpleTypeWithErrors()
    {
        $type = new MockStringPrimitiveType('mock-string-primitive', 'NOPE.', ['value' => [ValuePatternMatchRule::NAME => '/^[a-z-]+$/']]);
        $errs = $type->_getValidationErrors();
        $this->assertCount(1, $errs, var_export($errs, true));
    }

    public function testCanValidateComplexTypeNoErrors()
    {
        $type = new MockResourceType(
            'mock',
            null,
            [
                'identifier' => [
                    'class' => MockPrimitiveContainerType::class,
                    'value' => new MockPrimitiveContainerType(
                        'string',
                        [
                            'value' => [
                                'class' => MockStringPrimitiveType::class,
                                'value' => new MockStringPrimitiveType(
                                    'mock-string-primitive',
                                    'mock-1',
                                    ['value' => [ValuePatternMatchRule::NAME => '/^[a-z0-9-]+$/']],
                                ),
                            ],
                        ],
                    ),
                ],
            ],
        );
        $this->assertCount(1, $type->getIdentifier()->getValue()->_getCombinedValidationRules());
        $errs = $type->_getValidationErrors();
        $this->assertEmpty($errs, var_export($errs, true));
    }

    public function testCanValidateComplexTypeWithErrors()
    {
        $type = new MockResourceType(
            'mock',
            null,
            [
                'identifier' => [
                    'class' => MockPrimitiveContainerType::class,
                    'value' => new MockPrimitiveContainerType(
                        'string',
                        [
                            'value' => [
                                'class' => MockStringPrimitiveType::class,
                                'value' => new MockStringPrimitiveType(
                                    'mock-string-primitive',
                                    'mock_1',
                                    ['value' => [ValuePatternMatchRule::NAME => '/^[a-z-]+$/']],
                                ),
                            ],
                        ],
                    ),
                ],
            ],
        );
        $this->assertCount(1, $type->getIdentifier()->getValue()->_getCombinedValidationRules());
        $errs = $type->_getValidationErrors();
        $this->assertCount(1, $errs, var_export($errs, true));
    }

    public function testCanValidateSimpleCollectionFieldNoErrors()
    {
        $type = new MockElementType(
            'mock',
            [
                'code' => [
                    'class' => MockStringPrimitiveType::class,
                    'collection' => true,
                    'value' => [
                        new MockStringPrimitiveType(
                            'mock-string-primitive',
                            'mock-1',
                            ['value' => [ValuePatternMatchRule::NAME => '/^[a-z0-9-]+$/']],
                        ),
                        new MockStringPrimitiveType(
                            'mock-string-primitive',
                            'mock-2',
                            ['value' => [ValuePatternMatchRule::NAME => '/^[a-z0-9-]+$/']],
                        ),
                    ],
                ],
            ],
            [
                'code' => [
                    MinOccursRule::NAME => 2,
                ],
            ],
        );
        $errs = $type->_getValidationErrors();
        $this->assertCount(0, $errs, var_export($errs, true));
    }

    public function testCanValidateSimpleCollectionFieldErrors()
    {
        $type = new MockElementType(
            'mock',
            [
                'code' => [
                    'class' => MockStringPrimitiveType::class,
                    'collection' => true,
                    'value' => [
                        new MockStringPrimitiveType(
                            'mock-string-primitive',
                            'mock-1',
                            ['value' => [ValuePatternMatchRule::NAME => '/^[a-z0-9-]+$/']],
                        ),
                        new MockStringPrimitiveType(
                            'mock-string-primitive',
                            'mock-2',
                            ['value' => [ValuePatternMatchRule::NAME => '/^[a-z-]+$/']],
                        ),
                    ],
                ],
            ],
            [
                'code' => [
                    MinOccursRule::NAME => 3,
                ],
            ],
        );
        $errs = $type->_getValidationErrors();
        $this->assertCount(2, $errs, var_export($errs, true));
    }
}
