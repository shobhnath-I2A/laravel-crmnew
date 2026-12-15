<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
    }

    public function test_api_documentation_urls_use_the_current_application_host(): void
    {
        URL::forceRootUrl('http://crm.example.test');

        try {
            $html = view('setting.apidoc')->render();
        } finally {
            URL::forceRootUrl(null);
        }

        foreach ([
            '/api/destinationlist.php',
            '/API/packagelist.php',
            '/API/packagedetails.php',
            '/API/cmspages.php',
        ] as $endpoint) {
            $this->assertStringContainsString('http://crm.example.test'.$endpoint, $html);
        }

        $this->assertStringNotContainsString('crm2.i2a.co', $html);
    }
}
