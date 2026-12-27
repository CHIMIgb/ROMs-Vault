<?php
/**
 * tests/Integration/CatalogoNavegacionTest.php
 *
 * Regresion: las vistas publicas del catalogo (controlador home) cargan el
 * indicador de pagina con ambito "catalog" (isla rv-data-page-loading). El
 * login no lo carga.
 */

namespace Tests\Integration;

class CatalogoNavegacionTest extends IntegrationTestCase {

    public function testVistasCatalogoCarganIndicadorDePagina(): void {
        Server::resetCookies();

        // Catalogo general
        $home = $this->get('/');
        $this->assertSame(200, $home['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $home['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $home['body']);
        $this->assertStringContainsString('"scope":"catalog"', $home['body']);
        $this->assertStringContainsString('"text":"Cargando..."', $home['body']);

        // Ruta de emulacion (sin juego -> pagina de error del reproductor con layout)
        $play = $this->get('/jugar/no-existe');
        $this->assertSame(200, $play['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $play['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $play['body']);
        $this->assertStringContainsString('"scope":"catalog"', $play['body']);

        // Ruta de ficha inexistente (404 con layout del controlador home)
        $detail = $this->get('/juego/no-existe');
        $this->assertSame(404, $detail['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $detail['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $detail['body']);
        $this->assertStringContainsString('"scope":"catalog"', $detail['body']);

        Server::resetCookies();
    }

    public function testLoginNoCargaIndicadorDePagina(): void {
        Server::resetCookies();

        $login = $this->get('/auth/login');
        $this->assertSame(200, $login['status']);
        $this->assertStringNotContainsString('page-loading.js', $login['body']);
        $this->assertStringNotContainsString('rv-data-page-loading', $login['body']);
    }

    public function testIslaDelCargadorCatalogoUsaIdiomaActivo(): void {
        Server::resetCookies();

        // Flujo normal de cambio de idioma: ?lang=en fija la cookie y redirige.
        Server::get('/?lang=en');

        $resp = $this->get('/');
        $this->assertSame(200, $resp['status']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $resp['body']);
        $this->assertStringContainsString('"text":"Loading..."', $resp['body']);
        $this->assertStringContainsString('"scope":"catalog"', $resp['body']);
        $this->assertStringNotContainsString('"text":"Cargando..."', $resp['body']);

        Server::resetCookies();
    }
}
