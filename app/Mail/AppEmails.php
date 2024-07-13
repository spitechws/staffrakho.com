<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppEmails extends Mailable
{
    use Queueable, SerializesModels;
    private $view_name;
    public $param;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailData, $view_name)
    {
        if (!isset($mailData['subject'])) {
            dd('$mailData is missing subject attribute.');
        }
        $this->param = $mailData;
        $this->view_name = $view_name;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope(): Envelope
    {

        $from_name = isset($this->param['from_name']) ? $this->param['from_name'] : config('app.name');
        $from_email = env('MAIL_FROM_ADDRESS');
        // $reply_to = isset($this->param['reply_to']) ? $this->param['reply_to'] : env('MAIL_FROM_ADDRESS');
        // $reply_to_name = isset($this->param['reply_to_name']) ? $this->param['reply_to_name'] : $this->param['from_name'];
        return new Envelope(
            subject: $this->param['subject'],
            from: new Address($from_email, $from_name),
            // replyTo: [
            //     new Address($reply_to, $reply_to_name),
            // ],
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'email.' . $this->view_name,
            with: [
                'param' => $this->param
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
