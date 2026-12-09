<?php

namespace Tests\Feature\Settings;

use App\Models\Setting\EmailTemplate;
use Tests\Feature\FeatureTestCase;

class EmailTemplatesTest extends FeatureTestCase
{
    public function testItShouldAnswerNotFoundWhenTheTemplateOfGetDoesNotExist()
    {
        $this->loginAs()
            ->withExceptionHandling()
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson(route('settings.email-templates.get', ['id' => 999999]))
            ->assertStatus(404);

        $this->loginAs()
            ->withExceptionHandling()
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson(route('settings.email-templates.get'))
            ->assertStatus(404);
    }

    public function testItShouldAnswerNotFoundWhenTheTemplateOfUpdateDoesNotExist()
    {
        $this->loginAs()
            ->withExceptionHandling()
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->patchJson(route('settings.email-templates.update'), [
                'id' => 999999,
                'subject' => 'Subject',
                'body' => 'Body',
            ])
            ->assertStatus(404);
    }

    public function testItShouldStillGetAndUpdateAnExistingTemplate()
    {
        $template = EmailTemplate::first();

        $this->assertNotNull($template);

        $this->loginAs()
            ->getJson(route('settings.email-templates.get', ['id' => $template->id]))
            ->assertOk()
            ->assertJson(['success' => true, 'data' => ['id' => $template->id]]);

        $this->loginAs()
            ->patchJson(route('settings.email-templates.update'), [
                'id' => $template->id,
                'subject' => 'Updated subject',
                'body' => 'Updated body',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('Updated subject', $template->fresh()->subject);
    }
}
