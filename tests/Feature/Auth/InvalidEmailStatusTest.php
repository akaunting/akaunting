<?php

namespace Tests\Feature\Auth;

use App\Events\Email\InvalidEmailDetected;
use App\Exceptions\Handler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Symfony\Component\Mailer\Exception\HttpTransportException;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Tests\Feature\FeatureTestCase;

class InvalidEmailStatusTest extends FeatureTestCase
{
    public function testItShouldAnswerWithAValidStatusWhenTheMailProviderGivesNoCode()
    {
        Event::fake([InvalidEmailDetected::class]);

        $response = $this->renderMailerException($this->mailerException(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertStringContainsString('bad.user@example.com', $response->getContent());

        Event::assertDispatched(InvalidEmailDetected::class);
    }

    public function testItShouldShowThePageWithAValidStatusWhenTheMailProviderGivesNoCode()
    {
        Event::fake([InvalidEmailDetected::class]);

        $response = $this->renderMailerException($this->mailerException(), false);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertStringContainsString('bad.user@example.com', $response->getContent());
    }

    public function testItShouldKeepAValidStatusOfTheMailProvider()
    {
        Event::fake([InvalidEmailDetected::class]);

        $response = $this->renderMailerException($this->mailerException(422), true);

        $this->assertSame(422, $response->getStatusCode());
    }

    protected function mailerException(int $code = 0): HttpTransportException
    {
        return new HttpTransportException(
            'The address bad.user@example.com was refused by the provider.',
            $this->createMock(ResponseInterface::class),
            $code
        );
    }

    protected function renderMailerException(HttpTransportException $exception, bool $ajax)
    {
        $request = Request::create(route('forgot.store'), 'POST', ['email' => 'bad.user@example.com']);

        if ($ajax) {
            $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        }

        // Production answers with the web handler only when debug is off
        config(['app.debug' => false]);

        // The real handler: FeatureTestCase's withoutExceptionHandling() swaps the container's one for a rethrowing handler
        return (new Handler($this->app))->render($request, $exception);
    }
}
