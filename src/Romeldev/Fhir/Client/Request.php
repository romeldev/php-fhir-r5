<?php declare(strict_types=1);

namespace Romeldev\Fhir\Client;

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

use Romeldev\Fhir\Encoding\SerializeConfig;
use Romeldev\Fhir\Encoding\SerializeFormatEnum;
use Romeldev\Fhir\FHIRVersion;
use Romeldev\Fhir\Types\ResourceTypeInterface;

class Request
{
    /** @var string */
    public string $method;

    /** @var string */
    public string $path;

    /** @var int */
    public int $count;
    /** @var string */
    public string $since;
    /** @var string */
    public string $at;

    /**
     * The serialization format to use.
     *
     * @var string
     */
    public string $format;

    /** @var string */
    public string $sort;

    /**
     * FHIR version to set as the desired response version.
     *
     * @var \Romeldev\Fhir\FHIRVersion
     */
    public FHIRVersion $acceptVersion;

    /**
     * The resource to send as part of a write request.
     *
     * @var \Romeldev\Fhir\Types\ResourceTypeInterface
     */
    public ResourceTypeInterface $resource;

    /**
     * If a resource is defined, the config to use when serializing its data.
     *
     * @var \Romeldev\Fhir\Encoding\SerializeConfig
     */
    public SerializeConfig $resourceSerializeConfig;

    /**
     * Extra query parameters.
     *
     * @var array
     */
    public array $queryParams;

    /**
     * If true, headers from the response must be returned and defined in the response object.
     *
     * @see \Romeldev\Fhir\Client\Response::$headers
     *
     * @var bool
     */
    public bool $parseResponseHeaders;

    /**
     * Extra client clientOptions.  Possible entries will vary depending on what client implementation you are using.
     *
     * If using the provided client (@see \Romeldev\Fhir\Client\Client class),
     * these must be valid PHP curl clientOptions.
     */
    public array $clientOptions;

    /**
     * @param null|string|string $sort
     * @param \Romeldev\Fhir\Client\HTTPMethodEnum::* $method
     */
    public function __construct($method,
                                string $path,
                                ?int $count = null,
                                ?string $since = null,
                                ?string $at = null,
                                ?string $format = null,
                                $sort = null,
                                ?\Romeldev\Fhir\FHIRVersion $acceptVersion = null,
                                ?\Romeldev\Fhir\Types\ResourceTypeInterface $resource = null,
                                ?\Romeldev\Fhir\Encoding\SerializeConfig $resourceSerializeConfig = null,
                                ?array $queryParams = null,
                                ?bool $parseResponseHeaders = null,
                                ?array $clientOptions = null)
    {
        $this->method = $method;
        $this->path = $path;
        if (null !== $count) {
            $this->count = $count;
        }
        if (null !== $since) {
            $this->since = $since;
        }
        if (null !== $at) {
            $this->at = $at;
        }
        if (null !== $format) {
            $this->format = $format;
        }
        if (null !== $sort) {
            $this->sort = ($sort instanceof SortDirectionEnum) ? $sort->value : $sort;
        }
        if (null !== $acceptVersion) {
            $this->acceptVersion = $acceptVersion;
        }
        if (null !== $resource) {
            $this->resource = $resource;
        }
        if (null !== $resourceSerializeConfig) {
            $this->resourceSerializeConfig = $resourceSerializeConfig;
        }
        if (null !== $queryParams) {
            $this->queryParams = $queryParams;
        }
        if (null !== $parseResponseHeaders) {
            $this->parseResponseHeaders = $parseResponseHeaders;
        }
        if (null !== $clientOptions) {
            $this->clientOptions = $clientOptions;
        }
    }
}
