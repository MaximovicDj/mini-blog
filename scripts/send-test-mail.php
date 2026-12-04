<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

require '/var/www/html/vendor/autoload.php';

$app = require '/var/www/html/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

Mail::raw('Laravel je uspesno povezan sa Mailpit servisom.', function (Message $message): void {
    $message->to('developer@mini-blog.test')->subject('Mini Blog - provera Mailpit veze');
});

echo "Test mejl je poslat. Otvori http://localhost:8025\n";
