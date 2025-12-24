<?php

class LoaderBase
{
    /**
     * Correct PHPDoc for LoaderBase
     *
     * @template T of \Base
     * @param class-string<T> $className
     * @return ($className is class-string<T> ? T : \Undefined)
     */
    function doInit($className) {}
}
