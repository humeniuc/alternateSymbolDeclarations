<?php

class Loader extends LoaderBase
{
    public function test()
    {
        // 1.16.1: $base is correctly identified as \Base
        // 1.16.3: $base is incorrectly identified as mixed
        $base = $this->doInit(\Base::class);
        $base->base();

        // 1.16.1: $a is correctly identified as \A
        // 1.16.3: $a is incorrectly identified as mixed
        $a = $this->doInit(\A::class);
        $a->a();

        var_dump(get_class($base));
        var_dump(get_class($a));
    }


    public function test2()
    {
        $instance = new self();

        // All versions: $base is correctly identified as \Base
        $base = $instance->doInit(\Base::class);
        $base->base();

        // All versions: $a is correctly identified as \A
        $a = $instance->doInit(\A::class);
        $a->a();

        var_dump(get_class($base));
        var_dump(get_class($a));
    }
}
