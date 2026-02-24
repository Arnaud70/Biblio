<?php
$hash = '$2y$10$JUDfVXtatoZQJxsRJy9SHuuwWDcTEi8OpQZm6OEzlAgg9ReO44xFO';
$pw = 'wizy@2026';
if (password_verify($pw, $hash)) {
    echo "MATCH\n";
} else {
    echo "NO MATCH\n";
}
