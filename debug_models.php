<?php
require __DIR__ . '/vendor/autoload.php';

$u = new \App\Models\User(['id' => 1]);
var_dump('User id property', $u->id, 'attributes', $u->getAttributes());

$d = new \App\Models\Debt(['user_id' => 1]);
var_dump('Debt user_id property', $d->user_id, 'attributes', $d->getAttributes());
