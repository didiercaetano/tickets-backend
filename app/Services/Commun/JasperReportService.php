<?php

namespace App\Services\Commun;

use Illuminate\Support\Facades\Request;

class JasperReportService
{
    public string $url;
    public string $username;
    public string $password;

    function __construct()
    {
        $this->url = config('jasper-report.url');
        $this->username = config('jasper-report.username');
        $this->password = config('jasper-report.password');
    }
}
