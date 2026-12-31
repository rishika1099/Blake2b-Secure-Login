<?php
// Draws a banknote-style rosette whose shape comes entirely from a hex fingerprint.
// Same fingerprint, same rosette. Change one character of a password and it all changes.
function rosette($fingerprint, $label = '')
{
    $bytes = array_values(unpack('C*', hex2bin($fingerprint)));
    $svg = '';
    foreach ([[92, 14], [64, 12], [38, 10]] as $ring => [$radius, $copies]) {
        $b = array_slice($bytes, $ring * 5, 5);
        $petals = 4 + $b[0] % 9;
        $ripple = $petals * (2 + $b[1] % 3);
        $depth = 0.12 + $b[2] / 255 * 0.22;
        $fine = 0.03 + $b[3] / 255 * 0.09;
        $phase = $b[4] / 255 * 2 * M_PI;

        $points = [];
        for ($i = 0; $i < 360; $i++) {
            $t = $i / 360 * 2 * M_PI;
            $r = $radius * (1 - $depth + $depth * cos($petals * $t) + $fine * cos($ripple * $t + $phase));
            $points[] = round($r * cos($t), 1) . ',' . round($r * sin($t), 1);
        }
        $shape = implode(' ', $points);
        for ($c = 0; $c < $copies; $c++) {
            $turn = round(360 / $petals / $copies * $c, 2);
            $svg .= "<polygon class='ring$ring' points='$shape' transform='rotate($turn)'/>";
        }
    }
    $a11y = $label === '' ? "aria-hidden='true'" : "role='img' aria-label='" . htmlspecialchars($label, ENT_QUOTES) . "'";
    return "<svg class='rosette' viewBox='-100 -100 200 200' $a11y>$svg</svg>";
}
