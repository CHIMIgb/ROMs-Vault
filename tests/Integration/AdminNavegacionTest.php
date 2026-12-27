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
}
