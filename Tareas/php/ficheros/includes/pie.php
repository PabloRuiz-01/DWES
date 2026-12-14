<?php

$añoCreacion = 2026;
$añoActual = date("Y");

if ($añoCreacion == $añoActual) {
    echo "&copy" . $añoCreacion . " Pablo Ruiz Álvarez";
} else {
    echo "&copy" . $añoCreacion . "-" . $añoActual . " Pablo Ruiz Álvarez";
}
