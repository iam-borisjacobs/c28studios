<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    public function test_healthcheck_up_endpoint_returns_200_ok(): void
    {
        $response = $this->get('/up');

        $response->assertStatus(200);
    }

    public function test_dockerfile_and_docker_compose_enforce_multi_stage_and_non_root_standards(): void
    {
        $dockerfilePath = base_path('Dockerfile');
        $composePath = base_path('docker-compose.yml');
        $dockerignorePath = base_path('.dockerignore');

        $this->assertFileExists($dockerfilePath);
        $this->assertFileExists($composePath);
        $this->assertFileExists($dockerignorePath);

        $dockerfile = (string) file_get_contents($dockerfilePath);
        $this->assertStringContainsString('FROM node:20-alpine AS frontend-assets', $dockerfile);
        $this->assertStringContainsString('FROM composer:2 AS vendor-deps', $dockerfile);
        $this->assertStringContainsString('--ignore-platform-req=ext-intl', $dockerfile);
        $this->assertStringContainsString('--ignore-platform-req=php', $dockerfile);
        $this->assertStringContainsString('FROM php:8.2-fpm-alpine AS production-runtime', $dockerfile);
        $this->assertStringContainsString('apk upgrade --no-cache', $dockerfile);
        $this->assertStringContainsString('c28user', $dockerfile);
        $this->assertStringContainsString('HEALTHCHECK', $dockerfile);
        $this->assertStringContainsString('http://127.0.0.1:8080/up', $dockerfile);

        // Enforce non-root final USER directive (CWE-269 / T11)
        $matchedUsers = preg_match_all('/^\s*USER\s+(\S+)\s*$/m', $dockerfile, $userMatches);
        $this->assertGreaterThan(0, $matchedUsers, 'Dockerfile must declare a non-root USER instruction.');
        $lastUser = end($userMatches[1]);
        $this->assertSame('c28user', $lastUser);
        $this->assertNotSame('root', strtolower((string) $lastUser));

        $supervisor = (string) file_get_contents(base_path('docker/supervisor/supervisord.conf'));
        $this->assertStringContainsString('user=c28user', $supervisor);
        $this->assertStringNotContainsString('user=root', $supervisor);
        $this->assertStringContainsString('pidfile=/tmp/supervisord.pid', $supervisor);

        $this->assertStringContainsString('php artisan filament:assets --no-interaction', $dockerfile);

        $dockerignore = (string) file_get_contents($dockerignorePath);
        $this->assertStringContainsString('c28_landing_page.html', $dockerignore);
        $this->assertStringContainsString('c28_landing_page.css', $dockerignore);
        $this->assertStringContainsString('public/css/filament', $dockerignore);
        $this->assertStringContainsString('public/js/filament', $dockerignore);

        $gitignore = (string) file_get_contents(base_path('.gitignore'));
        $this->assertStringContainsString('/public/css/filament', $gitignore);
        $this->assertStringContainsString('/public/js/filament', $gitignore);

        $mockupHtml = (string) file_get_contents(base_path('c28_landing_page.html'));
        $this->assertStringNotContainsString('cdn.tailwindcss.com', $mockupHtml);
        $this->assertStringContainsString('./c28_landing_page.css', $mockupHtml);
        $this->assertFileExists(base_path('c28_landing_page.css'));

        $composer = json_decode((string) file_get_contents(base_path('composer.json')), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('^12.0', $composer['require']['laravel/framework'] ?? null);
        $this->assertArrayNotHasKey('audit', $composer['config'] ?? []);

        $compose = (string) file_get_contents($composePath);
        $this->assertStringContainsString('mysql:8.0', $compose);
        $this->assertStringContainsString('redis:7-alpine', $compose);
    }

    public function test_nginx_and_entrypoint_configs_enforce_devsecops_security_headers_and_caching(): void
    {
        $nginxPath = base_path('docker/nginx/default.conf');
        $opcachePath = base_path('docker/php/opcache.ini');
        $supervisorPath = base_path('docker/supervisor/supervisord.conf');
        $entrypointPath = base_path('docker/entrypoint.sh');

        $this->assertFileExists($nginxPath);
        $this->assertFileExists($opcachePath);
        $this->assertFileExists($supervisorPath);
        $this->assertFileExists($entrypointPath);

        $nginx = (string) file_get_contents($nginxPath);
        $this->assertStringContainsString('listen 8080', $nginx);
        $this->assertStringContainsString('add_header X-Frame-Options "SAMEORIGIN" always;', $nginx);
        $this->assertStringContainsString('add_header X-Content-Type-Options "nosniff" always;', $nginx);
        $this->assertStringContainsString('add_header Referrer-Policy "strict-origin-when-cross-origin" always;', $nginx);
        $this->assertStringContainsString('add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;', $nginx);
        $this->assertStringContainsString('location ^~ /build/', $nginx);
        $this->assertStringContainsString('location ~ /\.(?!well-known).*', $nginx);

        $entrypoint = (string) file_get_contents($entrypointPath);
        $this->assertStringContainsString('php artisan config:cache', $entrypoint);
        $this->assertStringContainsString('php artisan route:cache', $entrypoint);
        $this->assertStringContainsString('php artisan view:cache', $entrypoint);
        $this->assertStringContainsString('supervisord', $entrypoint);
    }

    public function test_github_actions_cicd_pipeline_and_production_env_template_exist_and_are_valid(): void
    {
        $workflowPath = base_path('.github/workflows/deploy.yml');
        $prodEnvPath = base_path('.env.production.example');

        $this->assertFileExists($workflowPath);
        $this->assertFileExists($prodEnvPath);

        $workflow = (string) file_get_contents($workflowPath);
        $this->assertStringContainsString('quality-and-tests:', $workflow);
        $this->assertStringContainsString('devsecops-container-scan:', $workflow);
        $this->assertStringContainsString('production-deploy-gate:', $workflow);
        $this->assertStringContainsString('aquasecurity/trivy-action', $workflow);
        $this->assertStringContainsString('php artisan test --ansi', $workflow);

        // Enforce every GitHub Action `uses:` is pinned to an immutable 40-char commit SHA (CWE-1357 / T6)
        $usesCount = preg_match_all('/^\s*uses:\s*([^\s#]+)/m', $workflow, $usesMatches);
        $this->assertSame(5, $usesCount);
        foreach ($usesMatches[1] as $actionRef) {
            $this->assertMatchesRegularExpression(
                '/^[^@]+@[0-9a-f]{40}$/',
                $actionRef,
                "GitHub Action '{$actionRef}' must be pinned to a full 40-character commit SHA."
            );
        }

        $prodEnv = (string) file_get_contents($prodEnvPath);
        $this->assertStringContainsString('APP_ENV=production', $prodEnv);
        $this->assertStringContainsString('APP_DEBUG=false', $prodEnv);
        $this->assertStringContainsString('SESSION_DRIVER=redis', $prodEnv);
        $this->assertStringContainsString('CACHE_STORE=redis', $prodEnv);
    }

    public function test_cpanel_deployment_config_and_env_template_are_valid(): void
    {
        $cpanelPath = base_path('.cpanel.yml');
        $cpanelEnvPath = base_path('.env.cpanel.example');

        $this->assertFileExists($cpanelPath);
        $this->assertFileExists($cpanelEnvPath);

        $cpanel = (string) file_get_contents($cpanelPath);
        $this->assertStringContainsString('export DEPLOYPATH=/home/maxihold/c28studios.dev', $cpanel);
        $this->assertStringContainsString('/bin/cp -R * $DEPLOYPATH/', $cpanel);
        $this->assertStringContainsString('ea-php82', $cpanel);
        $this->assertStringContainsString('artisan filament:assets --no-interaction', $cpanel);
        $this->assertStringContainsString('artisan storage:link', $cpanel);
        $this->assertStringContainsString('artisan migrate --force', $cpanel);
        $this->assertStringContainsString('if [ -f "$DEPLOYPATH/.env" ]', $cpanel);

        $cpanelEnv = (string) file_get_contents($cpanelEnvPath);
        $this->assertStringContainsString('APP_ENV=production', $cpanelEnv);
        $this->assertStringContainsString('APP_DEBUG=false', $cpanelEnv);
        $this->assertStringContainsString('APP_URL=https://c28studios.dev', $cpanelEnv);
        $this->assertStringContainsString('DB_HOST=127.0.0.1', $cpanelEnv);
        $this->assertStringContainsString('SESSION_DRIVER=database', $cpanelEnv);
        $this->assertStringContainsString('CACHE_STORE=database', $cpanelEnv);
        $this->assertStringContainsString('QUEUE_CONNECTION=database', $cpanelEnv);
    }
}

