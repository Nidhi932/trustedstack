<?php

namespace TeamPE\Argus\Utils\Notification\Contracts;

use TeamPE\Argus\Utils\Notification\Notification;

interface Notifiable
{
  public function send(Notification $notification): void;
}