<?php

namespace App\Notifications\Common;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;

class ImportFailed extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The most bytes of error messages (as JSON) stored in the database.
     */
    public const MAX_DATABASE_ERRORS_SIZE = 10000;

    /**
     * The error messages.
     *
     * @var array
     */
    public $errors;

    /**
     * Create a notification instance.
     *
     * @param  object  $errors
     */
    public function __construct($errors)
    {
        $this->errors = $errors;

        $this->onQueue('notifications');
    }

    /**
     * Get the notification's channels.
     *
     * @param  mixed  $notifiable
     * @return array|string
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject(trans('notifications.import.failed.title'))
            ->line(new HtmlString('<br><br>'))
            ->line(trans('notifications.import.failed.description'));

        foreach ($this->errors as $error) {
            $message->line(new HtmlString('<br><br>'));
            $message->line($error);
        }

        $message->line(new HtmlString('<br><br>'));

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => trans('notifications.menu.import_failed.title'),
            'description' => trans('notifications.menu.import_failed.description'),
            'errors' => $this->getErrorsForDatabase(),
        ];
    }

    /**
     * Keep the errors the database channel stores within the size of the data column (TEXT, 65,535 bytes).
     *
     * A chunk with many invalid rows gives hundreds of messages, and the whole payload is rejected with
     * "Data too long" when it does not fit. The mail still has all of them.
     *
     * @return array
     */
    protected function getErrorsForDatabase(): array
    {
        $errors = [];
        $size = 0;

        foreach (array_values((array) $this->errors) as $index => $error) {
            $size += strlen(json_encode($error)) + 1;

            if ($size > static::MAX_DATABASE_ERRORS_SIZE) {
                $errors[] = trans('general.more') . ': ' . (count((array) $this->errors) - $index);

                break;
            }

            $errors[] = $error;
        }

        return $errors;
    }
}
