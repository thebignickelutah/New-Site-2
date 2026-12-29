<?php
/* The Big Nickel: clean page addresses (like /classifieds or /listing/15).
   The server sends any address that isn't a real file here, and this hands back the site,
   which then shows the right page. Nothing else happens in this file. */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');
readfile(__DIR__ . '/index.html');
