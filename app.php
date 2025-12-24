<?php

require __DIR__. '/vendor/LoaderBase.php';

require __DIR__. '/Loader.php';
require __DIR__. '/Base.php';
require __DIR__. '/A.php';

$instance = new Loader();

$instance->test();
$instance->test2();
