<?php

define(
    "JWT_SECRET",
    "replace_this_with_a_very_long_random_secret_key_123456789"
);

define("ACCESS_TOKEN_EXPIRY", 900);      // 15 minutes
define("REFRESH_TOKEN_EXPIRY", 604800);  // 7 days
define("MAX_SESSION_LIFETIME", 2592000); // 30 days

// Google OAuth
define(
    "GOOGLE_CLIENT_ID",
   "603140624921-1vp8untt19ajfc27ijvgam89bg37fqm6.apps.googleusercontent.com"
);

define(
    "GOOGLE_CLIENT_SECRET",
    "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"
);

define(
    "GOOGLE_REDIRECT_URI",
    "http://localhost:8000/php/google_callback.php"
);
