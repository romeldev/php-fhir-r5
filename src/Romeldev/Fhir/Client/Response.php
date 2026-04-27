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

use Romeldev\Fhir\Encoding\SerializeFormatEnum;

class Response
{
    /**
     * HTTP request method.
     *
     * @var string
     */
    public string $method;

    /**
     * Request URL.
     *
     * @var string
     */
    public string $url;

    /**
     * The serialized format used to encode the request, if applicable.
     *
     * @var string
     */
    public string $requestFormat;

    /**
     * HTTP response status code.
     *
     * @var int
     */
    public int $code;

    /**
     * HTTP response headers.
     *
     * @var \Romeldev\Fhir\Client\ResponseHeaders
     */
    public ResponseHeaders $headers;

    /**
     * HTTP response body.
     *
     * @var string
     */
    public string $resp;

    /**
     * Client error.
     *
     * @var string
     */
    public string $err;

    /**
     * Client error number.
     *
     * @var int
     */
    public int $errno;

    /**
     * @param \Romeldev\Fhir\Client\HTTPMethodEnum::* $method
     */
    public function __construct($method,
                                string $url,
                                string $requestFormat)
    {
        $this->method = $method;
        $this->url = $url;
    }

    /**
     * Return the HTTP request method used.
     *
     * @return null|string
     */
    public function getMethod(): ?string
    {
        return $this->method ?? null;
    }

    /**
     * Return the full URL used.
     *
     * @return null|string
     */
    public function getURL(): ?string
    {
        return $this->url ?? null;
    }

    /**
     * Return the HTTP response code seen.
     *
     * @return null|int
     */
    public function getCode(): ?int
    {
        return $this->code ?? null;
    }

    /**
     * Return the HTTP response headers seen.
     *
     * @return null|\Romeldev\Fhir\Client\ResponseHeaders
     */
    public function getHeaders(): ?\Romeldev\Fhir\Client\ResponseHeaders
    {
        return $this->headers ?? null;
    }

    /**
     * Return the full response seen, if there was one.
     *
     * @return null|string
     */
    public function getResp(): ?string
    {
        return $this->resp ?? null;
    }

    /**
     * Client error message, if there was one.
     *
     * @return null|string
     */
    public function getErr(): ?string
    {
        return $this->err ?? null;
    }

    /**
     * Client error code, if there was one.
     *
     * @return null|int
     */
    public function getErrno(): ?int
    {
        return $this->errno ?? null;
    }

    /**
     * Attempts to extract the serialization format from the response Content-Type header.  Returns null if response
     * headers were not parsed, if the Content-Type header is not present or parseable.
     *
     * @return null|string
     */
    public function getResponseFormat(): ?string
    {
        if (!isset($this->headers)) {
            return $this->requestFormat ?? null;
        }
        $ctHeaders = $this->headers->get('content-type');
        if ([] === $ctHeaders) {
            return $this->requestFormat ?? null;
        }
        foreach ($ctHeaders as $header) {
            $lower = strtolower($header);
            switch (true) {
                case strpos($lower, 'application/json') !== false:
                case strpos($lower, 'application/fhir+json') !== false:
                case strpos($lower, 'application/json+fhir') !== false:
                    return SerializeFormatEnum::JSON;

                case strpos($lower, 'application/xml') !== false:
                case strpos($lower, 'application/fhir+xml') !== false:
                case strpos($lower, 'application/xml+fhir') !== false:
                    return SerializeFormatEnum::XML;
            }
        }
        return $this->requestFormat ?? null;
    }
}
