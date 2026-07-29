<?php

define(
    "JWT_SECRET",
    "replace_this_with_a_very_long_random_secret_key_123456789"
);

define("ACCESS_TOKEN_EXPIRY", 900);      // 15 minutes
define("REFRESH_TOKEN_EXPIRY", 604800);  // 7 days
define("MAX_SESSION_LIFETIME", 2592000); // 30 days