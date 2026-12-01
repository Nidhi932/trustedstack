<?php

namespace TeamPE\Argus\Utils\Notification;

class Notification
{
    protected $title;
    protected $message;
    protected $type;
    protected $mentions;
    protected $attachments = [];

    public function __construct($title, $message, $type = 'info', array $mentions = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->type = $type;
        $this->mentions = $mentions;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getMentions()
    {
        return $this->mentions;
    }

    public function setMentions(array $mentions)
    {
        $this->mentions = $mentions;
        return $this;
    }

    public function getAttachments(): array
    {
        return $this->attachments;
    }

    public function setAttachments(array $attachments)
    {
        $this->attachments = $attachments;
        return $this;
    }
}