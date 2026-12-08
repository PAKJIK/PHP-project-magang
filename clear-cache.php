<?php
echo "<h1>Clearing PHP Cache</h1>";

if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "<p>OPcache reset!</p>";
} else {
    echo "<p>OPcache not enabled!</p>";
}

if (function_exists('apc_clear_cache')) {
    apc_clear_cache();
    echo "<p>APC cache cleared!</p>";
} else {
    echo "<p>APC not enabled!</p>";
}

echo "<p>Cache cleared!</p>";
echo "<p><a href='index.php?url=user/index'>Go to User Index</a></p>";
