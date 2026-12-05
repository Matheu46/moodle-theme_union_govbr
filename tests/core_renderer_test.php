<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_union_govbr;

use advanced_testcase;
use core_courseformat\local\linearnavigationsettings;
use moodle_page;
use moodle_url;
use PHPUnit\Framework\Attributes\CoversClass;
use theme_union_govbr\output\core_renderer;

/**
 * Unit tests for theme_union_govbr core_renderer.
 *
 * @package    theme_union_govbr
 * @category   test
 * @copyright  2026 Matheus Mathias
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(core_renderer::class)]
final class core_renderer_test extends advanced_testcase {
    /**
     * Create a theme_union_govbr core_renderer configured for an activity page with body output started.
     *
     * @param bool $enablelinearnav Whether to enable linear navigation on format_topics (Moodle 5.3+)
     * @return core_renderer
     */
    private function create_started_activity_renderer(bool $enablelinearnav = false): core_renderer {
        global $CFG, $PAGE;

        $CFG->theme = 'union_govbr';

        if ($enablelinearnav && class_exists(linearnavigationsettings::class)) {
            set_config(linearnavigationsettings::SETTING_ENABLE_LINEAR_NAV, 1, 'format_topics');
        }

        $course = $this->getDataGenerator()->create_course(['format' => 'topics']);
        $module = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $this->getDataGenerator()->create_module('page', ['course' => $course->id]);

        $PAGE = new moodle_page();
        $PAGE->set_cm(get_coursemodule_from_id('page', $module->cmid), $course);
        $PAGE->set_url('/mod/page/view.php', ['id' => $module->cmid]);
        $PAGE->set_state(moodle_page::STATE_PRINTING_HEADER);
        $PAGE->set_state(moodle_page::STATE_IN_BODY);
        $PAGE->opencontainers->push('header/footer', '</body></html>');

        return new core_renderer($PAGE, RENDERER_TARGET_GENERAL);
    }

    /**
     * Create a simple theme_union_govbr core_renderer on a fresh moodle_page.
     *
     * @return core_renderer
     */
    private function create_renderer(): core_renderer {
        global $CFG;

        $CFG->theme = 'union_govbr';

        $page = new moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/');

        return new core_renderer($page, RENDERER_TARGET_GENERAL);
    }

    /**
     * Test that fatal_error suppresses the Moodle 5.3+ linear navigation footer.
     */
    public function test_fatal_error_hides_linear_navigation_footer(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();

        $renderer = $this->create_started_activity_renderer(true);

        $html = $renderer->fatal_error('Simulated fatal error', '', '', []);

        $this->assertStringContainsString('Simulated fatal error', $html);
        $this->assertStringNotContainsString('course-linear-navigation', $html);

        if (method_exists($PAGE, 'should_show_navigation_footer')) {
            $this->assertFalse($PAGE->should_show_navigation_footer());
        }
    }

    /**
     * Test that fatal_error categorizes 403, 404, and general errors properly.
     */
    public function test_fatal_error_categorization(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        // 403 via programmatic error code.
        $renderer = $this->create_started_activity_renderer();
        $html403 = $renderer->fatal_error('No access', '', '', [], null, 'nopermissions');
        $this->assertStringContainsString('badge-govbr-403', $html403);

        // 404 via programmatic error code.
        $renderer = $this->create_started_activity_renderer();
        $html404 = $renderer->fatal_error('Missing course', '', '', [], null, 'coursenotfound');
        $this->assertStringContainsString('badge-govbr-404', $html404);

        // 404 via exception class in backtrace.
        $renderer = $this->create_started_activity_renderer();
        $backtrace = [['exception' => 'dml_missing_record_exception']];
        $html404bt = $renderer->fatal_error('Missing record', '', '', $backtrace, null, '');
        $this->assertStringContainsString('badge-govbr-404', $html404bt);

        // 403 via exception class in backtrace.
        $renderer = $this->create_started_activity_renderer();
        $backtrace403 = [['exception' => 'required_capability_exception']];
        $html403bt = $renderer->fatal_error('Capability required', '', '', $backtrace403, null, '');
        $this->assertStringContainsString('badge-govbr-403', $html403bt);

        // General error fallback.
        $renderer = $this->create_started_activity_renderer();
        $htmlgen = $renderer->fatal_error('Unexpected failure', '', '', [], null, 'someunknownerror');
        $this->assertStringContainsString('badge-govbr-error', $htmlgen);
    }

    /**
     * Test that fatal_error accepts valid continue links and rejects invalid schemes.
     */
    public function test_fatal_error_continue_link_validation(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $renderer = $this->create_started_activity_renderer();
        $validurl = new moodle_url('/my/');
        $htmlvalid = $renderer->fatal_error('With link', '', $validurl, []);
        $this->assertStringContainsString($validurl->out(false), $htmlvalid);

        $renderer = $this->create_started_activity_renderer();
        $htmlinvalid = $renderer->fatal_error('With bad link', '', 'javascript:alert(1)', []);
        $this->assertStringNotContainsString('javascript:alert(1)', $htmlinvalid);
    }

    /**
     * Test parsing of dynamic footer columns and filtering of invalid URLs.
     */
    public function test_footer_columns_parsing(): void {
        $this->resetAfterTest();

        $renderer = $this->create_renderer();

        set_config('footer_columns', '', 'theme_union_govbr');
        $this->assertSame([], $renderer->footer_columns());

        $config = implode("\n", [
            'Orphan link|https://gov.br/orphan',
            '# Acesso à Informação',
            'Institucional|https://gov.br/institucional',
            'Invalid|javascript:alert(1)',
            '',
            '# Canais Oficiais',
            'Serviços|https://gov.br/servicos',
        ]);
        set_config('footer_columns', $config, 'theme_union_govbr');

        $columns = $renderer->footer_columns();
        $this->assertCount(2, $columns);
        $this->assertSame('Acesso à Informação', $columns[0]['title']);
        $this->assertCount(1, $columns[0]['links']);
        $this->assertSame('Institucional', $columns[0]['links'][0]['title']);
        $this->assertSame('https://gov.br/institucional', $columns[0]['links'][0]['url']);

        $this->assertSame('Canais Oficiais', $columns[1]['title']);
        $this->assertCount(1, $columns[1]['links']);
        $this->assertSame('https://gov.br/servicos', $columns[1]['links'][0]['url']);
    }

    /**
     * Test footer title, background class, social networks, and license helpers.
     */
    public function test_footer_helpers(): void {
        global $SITE;

        $this->resetAfterTest();

        $renderer = $this->create_renderer();

        // Title falls back to site fullname when empty.
        set_config('footer_title', '', 'theme_union_govbr');
        $this->assertSame(format_string($SITE->fullname, true, ['escape' => false]), $renderer->footer_title());

        set_config('footer_title', 'Portal Institucional', 'theme_union_govbr');
        $this->assertSame('Portal Institucional', $renderer->footer_title());

        // Background class.
        set_config('footer_background', 'dark', 'theme_union_govbr');
        $this->assertSame('', $renderer->footer_background_class());

        set_config('footer_background', 'light', 'theme_union_govbr');
        $this->assertSame('inverted', $renderer->footer_background_class());

        // Social networks.
        set_config('footer_show_social', 1, 'theme_union_govbr');
        set_config('footer_social_youtube', 'https://youtube.com/@example', 'theme_union_govbr');
        $this->assertTrue($renderer->footer_has_social());
        $networks = $renderer->footer_social_networks();
        $this->assertCount(1, $networks);
        $this->assertSame('youtube', $networks[0]['key']);

        set_config('footer_show_social', 0, 'theme_union_govbr');
        $this->assertFalse($renderer->footer_has_social());

        // License text.
        set_config('footer_license_custom', '', 'theme_union_govbr');
        $this->assertSame(get_string('footer_license_default', 'theme_union_govbr'), $renderer->footer_license_text());

        set_config('footer_license_custom', 'Custom license notice', 'theme_union_govbr');
        $this->assertStringContainsString('Custom license notice', $renderer->footer_license_text());
    }

    /**
     * Test Barra Gov.br injection in standard_top_of_body_html().
     */
    public function test_standard_top_of_body_html_barra_govbr(): void {
        $this->resetAfterTest();

        $renderer = $this->create_renderer();

        // Disabled by default.
        set_config('enablebarragovbr', 0, 'theme_union_govbr');
        $htmldisabled = $renderer->standard_top_of_body_html();
        $this->assertStringNotContainsString('govbr-header-sign', $htmldisabled);

        // Enabled with dark mode and mixed valid/invalid links.
        set_config('enablebarragovbr', 1, 'theme_union_govbr');
        set_config('govbr_header_sign', 'Ministério Teste', 'theme_union_govbr');
        set_config('govbr_header_background', 'dark', 'theme_union_govbr');
        set_config(
            'govbr_header_links',
            "Acesso|https://www.gov.br/acesso\nXSS|javascript:alert(1)",
            'theme_union_govbr'
        );

        $htmlenabled = $renderer->standard_top_of_body_html();
        $this->assertStringContainsString('Ministério Teste', $htmlenabled);
        $this->assertStringContainsString('dark-mode', $htmlenabled);
        $this->assertStringContainsString('https://www.gov.br/acesso', $htmlenabled);
        $this->assertStringNotContainsString('javascript:alert(1)', $htmlenabled);
    }
}
