<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

#[Signature('site:export {--out=dist : Folder to write the static site to}')]
#[Description('Render every page to static HTML so the site can run on GitHub Pages')]
class ExportSite extends Command
{
    public function handle(Kernel $kernel): int
    {
        $out = base_path($this->option('out'));
        File::deleteDirectory($out);
        File::ensureDirectoryExists($out);

        // Links and assets must point at the public URL, not at localhost.
        URL::forceRootUrl(rtrim(config('app.url'), '/'));
        URL::forceScheme(parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'https');

        $paths = ['/', ...collect(config('festival.acts'))->map(fn (array $act) => '/lineup/' . $act['slug'])];

        foreach ($paths as $path) {
            $response = $kernel->handle(Request::create($path));

            if ($response->getStatusCode() !== 200) {
                $this->error("{$path} returned {$response->getStatusCode()}");

                return self::FAILURE;
            }

            $file = $out . rtrim($path, '/') . '/index.html';
            File::ensureDirectoryExists(dirname($file));
            File::put($file, $response->getContent());
            $this->line("  exported {$path}");
        }

        File::copyDirectory(public_path('build'), $out . '/build');
        File::copyDirectory(public_path('images'), $out . '/images');
        File::put($out . '/.nojekyll', '');

        $this->info('Static site written to ' . $this->option('out') . '/');

        return self::SUCCESS;
    }
}
