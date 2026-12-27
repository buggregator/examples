<?php

require 'src/Stay.php';

date_default_timezone_set('Europe/Amsterdam');

$stay = new Stay('2027-03-26', '2027-03-29');

$nights = $stay->nights();
$total = $nights * 120;

require 'src/page.php';
