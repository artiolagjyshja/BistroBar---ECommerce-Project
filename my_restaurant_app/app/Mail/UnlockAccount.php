<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UnlockAccount extends Mailable
{
    use Queueable, SerializesModels;

    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Kodi i Zhbllokimit te Llogarise')
                    ->html("<h1>Llogaria juaj u bllokua</h1><p>Perdor kete kod per ta zhbllokuar: <strong>{$this->code}</strong></p>");
    }
}
