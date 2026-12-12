<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use ParseError;
use Tests\TestCase;

class BladeSyntaxTest extends TestCase
{
    public function test_all_blade_templates_compile_to_valid_php(): void
    {
        $files = File::allFiles(resource_path('views'));

        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $compiled = Blade::compileString(File::get($file->getPathname()));

            try {
                token_get_all($compiled, TOKEN_PARSE);
            } catch (ParseError $exception) {
                $this->fail($file->getRelativePathname().': '.$exception->getMessage());
            }
        }

        $this->assertNotEmpty($files, 'No Blade templates were found.');
    }
}
