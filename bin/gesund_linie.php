<?php
/* Angaben fuer den Healthcheck (bin/healthcheck, gesund.php). */
return array(
    'name' => 'Spotpreis aWATTar',
    'bibliothek' => 'html/spot_lib.php',
    'lage' => 'spot_gesund_lage',
    'takt' => array('cron.01min'),
    'konfig' => array('spot.json' => '.backup.json'),
    'vorher' => function () { spot_nur_lesen(true); spot_nur_zwischenspeicher(true); spot_tmpdir(false); },
);
