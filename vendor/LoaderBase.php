<?php

class LoaderBase
{
    /**
     * Bad PHPDoc.
     * Overriden in stubs/app.php
     *
     * @param string $className
     * @return \Base
     */
    public function doInit($className)
    {
        return new $className();
    }
}
