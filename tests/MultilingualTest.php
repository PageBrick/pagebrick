<?php

use PHPUnit\Framework\TestCase;

/** A site in more than one language: the main one at the root, extra ones under /en-us, /es-es or /pt-br. */
final class MultilingualTest extends TestCase
{
    private int $admin;

    protected function setUp(): void
    {
        pb_test_fresh_db();
        $GLOBALS['pb_config'] = pb_test_config();
        pb_migrate();
        pb_set_option('site_title', 'Página inicial');
        $this->admin = pb_create_user('Ana', 'ana@example.com', 'senha-de-teste-123', 'admin');
        pb_seed_demo();
        pb_set_site_locales(['en', 'es']);
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
        unset($GLOBALS['pb_content_locale']);
        pb_set_locale('pt-BR');
        http_response_code(200);
    }

    /** @return array{int, string} */
    private function visit(string $path): array
    {
        pb_test_new_request();
        unset($GLOBALS['pb_content_locale'], $GLOBALS['pbcf_used']);
        pb_set_locale(pb_site_locale());
        pb_load_plugins();
        $_SERVER['REQUEST_URI'] = $path;
        http_response_code(200);
        ob_start();
        pb_public('GET', $path);
        return [http_response_code(), ob_get_clean()];
    }

    /** Translates a page into English and publishes it. */
    private function translate(string $slug, string $title, array $data = [], string $newSlug = ''): array
    {
        $page = pb_page_by_slug($slug);
        $id = pb_page_translate($page['id'], 'en');
        $translation = pb_page_find($id);
        pb_page_save($id, ['title' => $title, 'slug' => $newSlug ?: pb_slugify($title), 'status' => 'published', 'seo_title' => '', 'seo_description' => '',
            'f' => array_replace_recursive($translation['data'], $data)], $this->admin);
        return pb_page_find($id);
    }

    public function test_languages_are_switched_on_in_the_panel(): void
    {
        $this->assertSame(['pt-BR', 'en', 'es'], pb_site_locales());
        pb_set_site_locales(['pt-BR', 'xx', 'es']);
        $this->assertSame(['pt-BR', 'es'], pb_site_locales(), 'the main language and unknown codes are ignored');
        $this->assertSame('/es-es/servicios', pb_locale_path('es', '/servicios'));
        $this->assertSame('/sobre', pb_locale_path('pt-BR', '/sobre'));
        $this->assertSame('/it-it/servizi', pb_locale_path('it', '/servizi'));
        $this->assertSame('it_IT', pb_og_locale('it'));
    }

    public function test_a_translated_page_lives_under_its_language_prefix(): void
    {
        $home = $this->translate('inicio', 'Home', ['hero' => ['title' => 'Say it in one sentence', 'button_link' => 'page:' . pb_page_by_slug('servicos')['id']]]);
        $about = $this->translate('sobre', 'About us', ['intro' => 'A short English intro.'], 'about');
        $this->assertSame('/en-us', pb_page_path($home));
        $this->assertSame('/en-us/about', pb_page_path($about));

        [$status, $html] = $this->visit('/en-us');
        $this->assertSame(200, $status);
        $this->assertStringContainsString('<html lang="en">', $html);
        $this->assertStringContainsString('Say it in one sentence', $html);
        $this->assertStringContainsString('Skip to content', $html, "the theme's fixed texts follow the language");
        $this->assertStringContainsString('href="/en-us/about"', $html, 'the menu leads to the translation');
        $this->assertStringContainsString('href="/servicos"', $html, 'a page not translated yet keeps its original address');
        $this->assertStringContainsString('<link rel="canonical" href="http://localhost/en-us">', $html);
        $this->assertStringContainsString('<link rel="alternate" hreflang="pt-BR" href="http://localhost/">', $html);
        $this->assertStringContainsString('<link rel="alternate" hreflang="en" href="http://localhost/en-us">', $html);

        $this->assertStringContainsString('A short English intro.', $this->visit('/en-us/about')[1]);
        $this->assertStringContainsString('Diga aqui, em uma frase', $this->visit('/')[1], 'the main language is untouched');
        $this->assertSame(404, $this->visit('/en-us/sobre')[0]);
        $this->assertSame(404, $this->visit('/es-es')[0], 'a language with no translated home page');
        $this->assertStringContainsString('/en-us/about', pb_sitemap_xml());

        pb_set_site_locales(['es']);
        $this->assertSame(404, $this->visit('/en-us/about')[0], 'a language switched off is not shown');
        $this->assertStringNotContainsString('/en-us/about', pb_sitemap_xml());
    }

    public function test_the_language_switcher_leads_to_the_same_page(): void
    {
        $this->translate('inicio', 'Home');
        $this->translate('sobre', 'About us', [], 'about');
        $this->visit('/sobre');
        $links = array_column(pb_language_links(), 'url', 'locale');
        $this->assertSame(['pt-BR' => '/sobre', 'en' => '/en-us/about'], $links, 'Spanish has no translation of this page nor a home page');

        $this->visit('/contato');
        $this->assertSame('/en-us', array_column(pb_language_links(), 'url', 'locale')['en'], 'no translation: that language\'s home page');
    }

    public function test_texts_of_appearance_and_contact_can_be_translated(): void
    {
        pb_save_settings(['footer' => ['text' => 'Rodapé em português'], 'contact' => ['phone' => '(19) 3333-4444']]);
        pb_save_settings_translation('en', ['footer' => ['text' => 'Footer in English'], 'contact' => ['phone' => 'nope', 'hours' => '']]);
        $this->assertArrayNotHasKey('phone', pb_settings_translation('en')['contact'] ?? [], 'only texts are translated');

        $GLOBALS['pb_content_locale'] = 'en';
        $this->assertSame('Footer in English', pb_settings()->footer->text->raw());
        $this->assertSame('(19) 3333-4444', pb_settings()->contact->phone->raw());
        unset($GLOBALS['pb_content_locale']);
        $this->assertSame('Rodapé em português', pb_settings()->footer->text->raw());
    }

    public function test_deleting_a_page_takes_its_translations_and_the_main_language_is_protected(): void
    {
        $about = $this->translate('sobre', 'About us', [], 'about');
        pb_page_delete(pb_page_by_slug('sobre')['id']);
        $this->assertNull(pb_page_find($about['id']));

        $this->expectExceptionMessage('já tem páginas traduzidas para English');
        $this->translate('servicos', 'Services');
        pb_set_site_locale('en');
    }

    public function test_the_panel_lists_translations_and_starts_new_ones(): void
    {
        $this->translate('sobre', 'About us', [], 'about');
        pb_test_new_request();
        $_SESSION = ['user_id' => $this->admin];
        ob_start();
        pb_admin('GET', '/admin/pages');
        $html = ob_get_clean();
        $this->assertStringContainsString('Traduções', $html);
        $this->assertStringContainsString('>EN</a>', $html, 'the existing English translation');
        $this->assertStringContainsString('+ ES', $html, 'a button to start the Spanish one');
        $this->assertStringNotContainsString('>About us<', $html, 'translations are not listed as pages of their own');

        ob_start();
        $_GET = ['idioma' => 'en'];
        pb_admin('GET', '/admin/settings');
        $_GET = [];
        $this->assertStringContainsString('Textos em English', ob_get_clean());
    }

    public function test_a_translated_page_keeps_working_parts_of_the_main_language(): void
    {
        pb_save_settings(['contact' => ['whatsapp' => '(19) 99999-8888']]);
        $this->translate('inicio', 'Home');
        $this->assertStringContainsString('wa.me/5519999998888', $this->visit('/en-us')[1], 'the number typed on a Brazilian site keeps +55 in English');

        $this->translate('politica-de-privacidade', 'Privacy policy', [], 'privacy-policy');
        $contact = pb_page_find($this->translate('contato', 'Contact', [], 'contact')['id']);
        pb_activate_plugin('contact-form');
        $form = $this->visit('/en-us/contact')[1];
        $this->assertStringContainsString('<a href="/en-us/privacy-policy">Privacy policy</a></p>', $form, 'the form\'s privacy link in the page\'s language');
        $this->assertStringContainsString('action="/en-us/contato/enviar"', $form, 'the form is sent in the page\'s language');

        // A form with errors comes back in English: messages, menus and fixed texts.
        $send = function (string $path) use ($contact): string {
            pb_test_new_request();
            unset($GLOBALS['pb_content_locale']);
            pb_set_locale('pt-BR');
            pb_load_plugins();
            $_POST = ['page' => (string) $contact['id'], 'name' => '', 'email' => 'x', 'message' => '', '_t' => '1', '_s' => 'x', 'website' => ''];
            ob_start();
            pb_public('POST', $path);
            $_POST = [];
            return ob_get_clean();
        };
        $html = $send('/en-us/contato/enviar');
        $this->assertStringContainsString('<html lang="en">', $html);
        $this->assertStringContainsString('Enter your name.', $html);
        // A theme's older copy of the form may still send without the prefix: the page keeps its own language.
        $this->assertStringContainsString('<html lang="en">', $send('/contato/enviar'));
        $this->assertSame('pt-BR', pb_locale(), 'after rendering, the request is back in its own language');
    }

    public function test_link_pickers_and_reserved_addresses(): void
    {
        $this->translate('sobre', 'About us', [], 'about');
        $picker = pb_link_input('f-x', 'f[x]', '');
        $this->assertStringContainsString('>Sobre</option>', $picker);
        $this->assertStringNotContainsString('>About us</option>', $picker, 'translations are reached through their original');

        $id = pb_page_create('Admin', 'page');
        $this->assertSame('admin-2', pb_page_find($id)['slug'], 'never the panel\'s address');
        $this->assertSame('docs-2', pb_page_find(pb_page_create('Docs', 'page'))['slug'], '.htaccess blocks /docs');
        $this->expectExceptionMessage('é reservado');
        pb_page_save($id, ['title' => 'Admin', 'slug' => 'en-us', 'status' => 'published', 'seo_title' => '', 'seo_description' => '', 'f' => []], $this->admin);
    }

    public function test_ready_made_content_can_bring_translations(): void
    {
        pb_set_site_locales([]);
        pb_import_content([
            'pages' => [['title' => 'Novidades', 'slug' => 'novidades', 'template' => 'page', 'data' => ['intro' => 'Em português.'],
                'translations' => ['es' => ['title' => 'Novedades', 'slug' => 'novedades', 'data' => ['intro' => 'En español.']]]]],
            'settings_translations' => ['es' => ['footer' => ['text' => 'Pie en español']]],
        ], PB_ROOT . '/core/demo');
        $this->assertSame(['pt-BR', 'es'], pb_site_locales(), 'the language of the translations was switched on');
        $this->assertStringContainsString('En español.', $this->visit('/es-es/novedades')[1]);
        $this->assertSame('Pie en español', pb_settings_translation('es')['footer']['text']);
    }

    public function test_ready_made_content_can_replace_a_page(): void
    {
        $services = pb_page_by_slug('servicos');
        $english = $this->translate('servicos', 'Services', [], 'services');
        $features = ['title' => 'Recursos', 'slug' => 'recursos', 'replaces' => 'servicos', 'template' => 'page', 'data' => ['intro' => 'Tudo.'],
            'translations' => ['en' => ['title' => 'Features', 'slug' => 'features', 'data' => ['intro' => 'Everything.']]]];
        pb_import_content(['pages' => [$features], 'menus' => ['main' => [['label' => 'Recursos', 'link' => 'page:recursos']]]], PB_ROOT . '/core/demo');

        $this->assertSame('recursos', pb_page_find($services['id'])['slug'], 'the same page, at the new address');
        $this->assertSame('features', pb_page_find($english['id'])['slug'], 'its translation moved too');
        $this->assertNull(pb_page_by_slug('servicos'), 'no leftover Services page');
        $this->assertSame('/recursos', pb_menu('main')[0]['url']);
        $this->assertStringContainsString('Everything.', $this->visit('/en-us/features')[1]);

        pb_import_content(['pages' => [$features]], PB_ROOT . '/core/demo');
        $this->assertSame($services['id'], pb_page_by_slug('recursos')['id'], 'importing again finds it at its new address');
    }

    public function test_switching_the_main_language_then_importing_keeps_the_pages(): void
    {
        $about = pb_page_by_slug('sobre');
        $services = pb_page_by_slug('servicos');
        pb_set_site_locale('en'); // a site installed in Portuguese that becomes English later
        $count = (int) pb_db()->query('SELECT COUNT(*) FROM ' . pb_table('pages'))->fetchColumn();
        pb_import_content(['pages' => [
            ['title' => 'About', 'slug' => 'sobre', 'template' => 'page', 'translations' => ['pt-BR' => ['title' => 'Sobre', 'slug' => 'sobre']]],
            ['title' => 'Features', 'slug' => 'features', 'replaces' => 'servicos', 'template' => 'page'],
        ]], PB_ROOT . '/core/demo');

        $this->assertSame($about['id'], pb_page_by_slug('about')['id'], 'the page made in Portuguese, now at its English address');
        $this->assertSame($services['id'], pb_page_by_slug('features')['id']);
        $this->assertNull(pb_page_by_slug('sobre'), 'no leftover Portuguese address in the main language');
        $this->assertSame('sobre', pb_page_translation(pb_page_find($about['id']), 'pt-BR')['slug']);
        $this->assertSame($count + 1, (int) pb_db()->query('SELECT COUNT(*) FROM ' . pb_table('pages'))->fetchColumn(), 'only the translation is new');
    }

    public function test_content_in_another_language_waits_and_the_panel_keeps_its_language(): void
    {
        $english = ['locale' => 'en', 'pages' => [['title' => 'About', 'slug' => 'sobre', 'template' => 'page']]];
        try {
            pb_import_content($english, PB_ROOT . '/core/demo');
            $this->fail('English content went into a Portuguese site');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('Endereço e idiomas', $e->getMessage());
        }
        $this->assertSame('Sobre', pb_page_by_slug('sobre')['title'], 'nothing was changed');

        $this->assertSame('pt-BR', pb_find_user($this->admin)['locale'], 'an account starts in the language it was made in');
        pb_set_site_locale('en');
        $this->assertSame('pt-BR', pb_find_user($this->admin)['locale'], 'the panel keeps its language');
        pb_import_content($english, PB_ROOT . '/core/demo');
        $this->assertSame('About', pb_page_by_slug('about')['title']);
    }

    public function test_the_panel_language_is_independent_of_the_site(): void
    {
        // Accounts from before 1.0.3 had none and followed the site: the migration gives them the one they saw.
        pb_db()->exec('UPDATE ' . pb_table('users') . ' SET locale = NULL');
        pb_db()->exec('ALTER TABLE ' . pb_table('users') . ' DROP COLUMN prefs, DROP COLUMN invited_at, DROP COLUMN avatar'); // a site from that time doesn't have the later columns yet
        pb_db()->exec('ALTER TABLE ' . pb_table('pages') . ' DROP COLUMN draft, DROP COLUMN draft_at');
        pb_set_option('db_version', '5');
        pb_migrate();
        $this->assertSame('pt-BR', pb_find_user($this->admin)['locale']);

        pb_set_locale('es'); // an account made by someone using the panel in Spanish
        $id = pb_create_user('Bea', 'bea@example.com', 'senha-de-teste-123', 'editor');
        $this->assertSame('es', pb_find_user($id)['locale']);
        pb_set_locale('pt-BR');

        unset($_SERVER['HTTP_ACCEPT_LANGUAGE']);
        $this->assertSame('en', pb_browser_locale('en'), 'the sign-in screen falls back to the site when the browser says nothing');
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'es-ES,es;q=0.9';
        $this->assertSame('es', pb_browser_locale('en'), 'otherwise it speaks the browser\'s language');
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'it-IT,it;q=0.9,en;q=0.8';
        $this->assertSame('it', pb_browser_locale('en'));
        unset($_SERVER['HTTP_ACCEPT_LANGUAGE']);
    }

    public function test_the_site_address_can_change_in_the_panel(): void
    {
        $this->assertSame('https://example.com', pb_validate_site_url(' https://example.com/ '));
        $this->assertSame('https://example.com/site', pb_validate_site_url('https://example.com/site'));
        foreach (['example.com', 'ftp://example.com', 'https://example.com/?a=1', 'javascript:alert(1)', 'https://user:pass@example.com'] as $wrong) {
            try {
                pb_validate_site_url($wrong);
                $this->fail("accepted $wrong");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('https://', $e->getMessage());
            }
        }
        pb_set_option('site_url', 'https://example.com');
        $this->assertSame('https://example.com/about', pb_absolute_url('/about'));

        // Settings (gear) → Address and languages: a wrong address saves nothing, not even the language sent with it.
        $_SESSION['user_id'] = $this->admin;
        $_POST = ['site_url' => 'pagebrick.org', 'locale' => 'en', 'locales' => ['es']];
        ob_start();
        pb_admin('POST', '/admin/general');
        $html = ob_get_clean();
        $_POST = [];
        $this->assertSame(422, http_response_code());
        $this->assertStringContainsString('https://', $html);
        $this->assertSame(['pt-BR', 'en', 'es'], pb_site_locales());
        $this->assertSame('https://example.com/about', pb_absolute_url('/about'));
    }

    public function test_ready_made_content_follows_the_site_language_not_the_panel(): void
    {
        $about = pb_page_by_slug('sobre');
        pb_set_locale('en'); // an administrator whose panel speaks English, on a Portuguese site
        pb_import_content(['pages' => [['title' => 'Sobre nós', 'slug' => 'sobre', 'template' => 'page']]], PB_ROOT . '/core/demo');
        $this->assertSame('Sobre nós', pb_page_find($about['id'])['title'], 'the same page, not a new "about"');
        $this->assertNull(pb_page_by_slug('about'));
        $this->assertSame('en', pb_locale(), 'the panel keeps its language');
    }
}
