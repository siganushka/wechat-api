<?php

declare(strict_types=1);

use Siganushka\ApiFactory\Wechat\Core\TokenExtension;
use Siganushka\ApiFactory\Wechat\Offiaccount\User;

require __DIR__.'/_autoload.php';

$request = new User();
$request->extend(new TokenExtension($mpConfiguration));

$result = $request->send();
dump($result);
