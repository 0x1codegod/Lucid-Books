<?php
echo 7 + 2, " ", 7 - 2, " ", 7 * 2, " ", 7 / 2, "\n";
echo 33 % 2, " ", 10 % 4, " ", -7 % 3, "\n";
echo 2 ** 10, " ", intdiv(7, 2), " ", fmod(7.5, 2), "\n";
echo 4 + 2 - 2 / 2, " ", (4 + 2 - 2) / 2, "\n";
echo round(4.567, 2), " ", floor(4.9), " ", ceil(4.1), " ", abs(-3), " ", max(3, 9, 4), " ", min(3, 9, 4), "\n";
var_dump(10 / 5, 10 / 4);
echo 0.1 + 0.2 == 0.3 ? "equal" : "not equal", "\n";
echo round(0.1 + 0.2, 2) == 0.3 ? "equal after rounding" : "still not equal", "\n";
