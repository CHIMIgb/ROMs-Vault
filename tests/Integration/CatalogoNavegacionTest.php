<?php
/**
 * tests/Integration/CatalogoNavegacionTest.php
 *
 * Regresion: todas las vistas con layout (catalogo, login, paginas de error)
 * cargan el indicador de pagina (isla rv-data-page-loading) para dar feedback
 * al navegar entre vistas del sitio.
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
        $this->assertStringContainsString('"text":"Cargando..."', $home['body']);

        // Ruta de emulacion (sin juego -> pagina de error del reproductor con layout)
        $play = $this->get('/jugar/no-existe');
        $this->assertSame(200, $play['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $play['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $play['body']);

        // Ruta de ficha inexistente (404 con layout del controlador home)
        $detail = $this->get('/juego/no-existe');
        $this->assertSame(404, $detail['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $detail['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $detail['body']);

        Server::resetCookies();
    }

    public function testLoginCargaIndicadorDePaginaParaVolverAlCatalogo(): void {
        Server::resetCookies();

        $login = $this->get('/auth/login');
        $this->assertSame(200, $login['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $login['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $login['body']);
        $this->assertStringContainsString('"text":"Cargando..."', $login['body']);
        $this->assertStringContainsString('src="public/js/views/auth/login.js"', $login['body']);

        Server::resetCookies();
    }

    public function testPaginasDeErrorCarganIndicadorDePagina(): void {
        Server::resetCookies();

        // Vista de error del controlador ErrorsController
        $errors = $this->get('/errors/notFound');
        $this->assertSame(404, $errors['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $errors['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $errors['body']);
        $this->assertStringContainsString('"text":"Cargando..."', $errors['body']);

        // Controlador inexistente: 404 directo de index.php con layout
        $unknown = $this->get('/controlador-inexistente');
        $this->assertSame(404, $unknown['status']);
        $this->assertStringContainsString('src="public/js/views/common/page-loading.js"', $unknown['body']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $unknown['body']);

        Server::resetCookies();
    }

    public function testIslaDelCargadorCatalogoUsaIdiomaActivo(): void {
        Server::resetCookies();

        // Flujo normal de cambio de idioma: ?lang=en fija la cookie y redirige.
        Server::get('/?lang=en');

        $resp = $this->get('/');
        $this->assertSame(200, $resp['status']);
        $this->assertStringContainsString('id="rv-data-page-loading"', $resp['body']);
        $this->assertStringContainsString('"text":"Loading..."', $resp['body']);
        $this->assertStringNotContainsString('"text":"Cargando..."', $resp['body']);

        Server::resetCookies();
    }
}
