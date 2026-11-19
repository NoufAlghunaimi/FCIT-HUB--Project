<?php
/**
 * FCIT Student Hub - local entry point.
 * Keep the real application in public/ and redirect the visitor there.
 * This file is not a security control on its own; see .htaccess.
 */
header('Location: public/', true, 302);
exit;
