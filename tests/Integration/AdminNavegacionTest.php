<?php
/**
 * tests/Integration/AdminNavegacionTest.php
 * Regresión: las vistas de admin no duplican en el contenido el acceso al
 * Dashboard/Panel que ya vive en el header global.
 */

namespace Tests\Integration;

class AdminNavegacionTest extends IntegrationTestCase {

    public function testListadosAdminNoDuplicanBotonVolverAlDashboard(): void {
        $this->login();

        foreach (['/consola/index', '/emulador/index', '/categoria/index'] as $path) {
            $resp = $this->get($path);
            $body = $resp['body'];

            $this->assertSame(200, $resp['status'], "La vista $path debe responder 200.");
            $this->assertStringNotContainsString('arrow-left', $body, "No debe existir boton Volver al dashboard en $path.");
            $this->assertStringContainsString('admin-header-actions', $body, "La cabecera debe conservar el boton de alta en $path.");
        }

        $this->logout();
    }

    public function testTfaNoDuplicaBotonVolverAlPanel(): void {
        $this->login();

        $resp = $this->get('/admin/tfa');
        $body = $resp['body'];

        $this->assertSame(200, $resp['status']);
        $this->assertStringNotContainsString('Volver al panel', $body);
        $this->assertStringNotContainsString('admin-header-actions', $body);

        $this->logout();
    }

    public function testVistasAdminCarganIndicadorDePagina(): void {
        $this->login();

        foreach (['/admin/dashboard', '/consola/index', '/emulador/index', '/categoria/index', '/admin/tfa'] as $path) {
            $resp = $this->get($path);
            $body = $resp['body'];

            $this->assertSame(200, $resp['status'], "La vista $path debe responder 200.");
            $this->assertStringContainsString('src="public/js/views/admin/page-loading.js"', $body, "Falta el loader en $path");
            $this->assertStringContainsString('id="rv-data-page-loading"', $body, "Falta la isla del loader en $path");
            $this->assertStringContainsString('Cargando...', $body, "Falta el texto de carga en $path");
        }

        $this->logout();
    }

    public function testCatalogoYLoginNoCarganIndicadorAdmin(): void {
        Server::resetCookies();

        $public = $this->get('/');
        $this->assertSame(200, $public['status']);
        $this->assertStringNotContainsString('page-loading.js', $public['body']);
        $this->assertStringNotContainsString('rv-data-page-loading', $public['body']);

        $login = $this->get('/auth/login');
        $this->assertSame(200, $login['status']);
        $this->assertStringNotContainsString('page-loading.js', $login['body']);
        $this->assertStringNotContainsString('rv-data-page-loading', $login['body']);
    }

    public function testIslaDelCargadorUsaElIdiomaActivo(): void {
        $this->login();

        // Flujo normal de cambio de idioma: ?lang=en fija la cookie y redirige.
        Server::get('/?lang=en');

        $resp = $this->get('/admin/dashboard');
        $this->assertSame(200, $resp['status']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $resp['body']);
        $this->assertStringContainsString('{"text":"Loading..."}', $resp['body']);
        $this->assertStringNotContainsString('{"text":"Cargando..."}', $resp['body']);

        $this->logout();
    }
}
