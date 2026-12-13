<?php
// A one-line comment
# Another style of one-line comment
echo "Line one\n"; // a comment after code

/*
   A comment that
   runs over several lines.
*/
echo "Line two\n";

/**
 * A "doc comment" describes the function below.
 * Editors read these and show them as hints.
 */
function hello(): string
{
    return "hi";
}
echo hello(), "\n";
