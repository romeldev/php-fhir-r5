<?php declare(strict_types=1);

namespace Tests\Romeldev\Fhir;

class Php74NamedArgs
{
    /**
     * PHP 7.4-compatible substitute for `new $class(name: arg, ...)`.
     * Resolves the positional order by introspecting the constructor signature.
     *
     * @param string $class
     * @param array  $namedArgs  associative array param-name => value
     * @return object
     */
    public static function instantiate(string $class, array $namedArgs)
    {
        $reflection = new \ReflectionClass($class);
        $ctor = $reflection->getConstructor();
        if ($ctor === null) {
            return $reflection->newInstance();
        }
        $positional = [];
        foreach ($ctor->getParameters() as $param) {
            $name = $param->getName();
            if (array_key_exists($name, $namedArgs)) {
                $positional[] = $namedArgs[$name];
            } elseif ($param->isDefaultValueAvailable()) {
                $positional[] = $param->getDefaultValue();
            } elseif ($param->allowsNull()) {
                $positional[] = null;
            } else {
                $positional[] = null;
            }
        }
        return $reflection->newInstanceArgs($positional);
    }
}
