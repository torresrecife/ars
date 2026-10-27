<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BugReport extends Model
{
    protected $table = 'bug_reports';

    protected $fillable = array(
        'source', 'user_id', 'reporter_name', 'title', 'description', 'steps', 'priority', 'status',
        'source_url', 'source_route', 'user_agent', 'viewport', 'attachment_path',
        'attachment_name', 'attachment_mime', 'attachment_size',
    );
}
