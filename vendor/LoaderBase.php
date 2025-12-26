<?php

class LoaderBase
{
    /**
     * Bad PHPDoc for vendor/LoaderBase
     * Overriden in alternateSymbolDeclarations/LoaderBaseAlternate.php
     *
     * @param string $className
     * @return \Base
     */
    public function doInit($className)
    {
        return new $className();
    }
}
