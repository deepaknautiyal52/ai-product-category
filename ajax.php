<?php

require_once __DIR__ . '/bootstrap.php';

use App\Controllers\AIController;

(new AIController())->suggest();
