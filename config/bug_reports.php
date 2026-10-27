<?php

return array(
    'source' => env('BUG_REPORT_SOURCE', 'ARS'),
    'disk' => env('BUG_REPORT_DISK', 'local'),
    'directory' => env('BUG_REPORT_DIRECTORY', 'bug-reports'),
    'max_attachment_kb' => 5120,
);
