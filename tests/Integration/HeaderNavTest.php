<?php
/**
 * tests/Integration/HeaderNavTest.php
 * Navegación del header según el estado de sesión y accesos admin
 * visibles solo en vistas del panel admin.
 */

namespace Tests\Integration;

class HeaderNavTest extends IntegrationTestCase {

    public function testHeaderAnonimoMuestraCatalogoEIniciarSesionSinEnlacesAdmin(): void {
        Server::resetCookies();
        $resp = $this->get('/');

        $this->assertSame(200, $resp['status']);
        $body = $resp['body'];

        $this->assertStringContainsString('href="/auth/login"', $body);
        $this->assertStringContainsString('Iniciar sesión', $body);
        $this->assertStringNotContainsString('href="/admin/dashboard"', $body);
        $this->assertStringNotContainsString('href="/consola/index"', $body);
        $this->assertStringNotContainsString('href="/emulador/index"', $body);
        $this->assertStringNotContainsString('href="/categoria/index"', $body);
        $this->assertStringNotContainsString('href="/admin/tfa"', $body);
        $this->assertStringNotContainsString('href="/auth/logout"', $body);
    }

    public function testHeaderConSesionMuestraDashboardYCerrarSesionSinEnlacesAdmin(): void {
        $this->login();
        $resp = $this->get('/');

        $this->assertSame(200, $resp['status']);
        $body = $resp['body'];

        $this->assertStringContainsString('href="/admin/dashboard"', $body);
        $this->assertStringContainsString('Dashboard', $body);
        $this->assertStringContainsString('href="/auth/logout"', $body);
        $this->assertStringNotContainsString('href="/consola/index"', $body);
        $this->assertStringNotContainsString('href="/emulador/index"', $body);
        $this->assertStringNotContainsString('href="/categoria/index"', $body);
        $this->assertStringNotContainsString('href="/admin/tfa"', $body);
        $this->assertStringNotContainsString('href="/auth/login"', $body);

        $this->logout();
    }

    public function testDashboardMuestraEnlacesASeccionesAdmin(): void {
        $this->login();
        $resp = $this->get('/admin/dashboard');

        $this->assertSame(200, $resp['status']);
        $body = $resp['body'];

        $this->assertStringContainsString('href="/consola/index"', $body);
        $this->assertStringContainsString('href="/emulador/index"', $body);
        $this->assertStringContainsString('href="/categoria/index"', $body);
        $this->assertStringContainsString('href="/admin/tfa"', $body);
        $this->assertStringContainsString('href="/admin/dashboard"', $body);
        $this->assertStringContainsString('href="/auth/logout"', $body);

        $this->logout();
    }

    public function testVistasAdminMuestranEnlacesASeccionesEnElHeader(): void {
        $this->login();

        foreach (['/admin/dashboard', '/consola/index', '/emulador/index', '/categoria/index', '/admin/tfa'] as $path) {
            $resp = $this->get($path);

            $this->assertSame(200, $resp['status'], "La vista $path debe responder 200.");
            $body = $resp['body'];

            $this->assertStringContainsString('href="/admin/dashboard"', $body, "Falta Dashboard en $path");
            $this->assertStringContainsString('href="/consola/index"', $body, "Falta Consolas en $path");
            $this->assertStringContainsString('href="/emulador/index"', $body, "Falta Emuladores en $path");
            $this->assertStringContainsString('href="/categoria/index"', $body, "Falta Categorias en $path");
            $this->assertStringContainsString('href="/admin/tfa"', $body, "Falta 2FA en $path");
            $this->assertStringContainsString('href="/auth/logout"', $body, "Falta Cerrar sesion en $path");
        }

        $this->logout();
    }
}
