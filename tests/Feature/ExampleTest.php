<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    #[Test]
    public function the_application_redirects_root_to_the_default_locale(): void
    {
        $response = $this->withHeaders(['Accept-Language' => null])->get('/');

        $response->assertRedirect('/ar');
    }
}
