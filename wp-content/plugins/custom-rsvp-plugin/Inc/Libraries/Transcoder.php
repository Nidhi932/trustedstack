<?php

namespace IncRsvp\Libraries;

/**
 * Encodes/Decodes text with the goal to provide confidentiality while transferring over http.
 */
class Transcoder
{

    protected $plainText = '';
    protected $cipherText = '';
    protected $separator = '.';

    /**
     * @param string $text text to be encoded/decoded
     * @param string $type possible values: plain/cipher
     */
    public function __construct(string $text, string $type = 'plain')
    {
        if ('plain' === $type) {
            $this->plainText = $text;
        } else if ('cipher' === $type) {
            $this->cipherText = $text;
        }
    }

    /**
     * base64 encodes it and then converts the resulting string to ascii representation
     *
     * @return string
     */
    public function encode() : string
    {
        if (!$this->plainTextValid()) {
            return false;
        }
        $base64EncodedString = base64_encode($this->plainText);
        $asciiRepresentation = '';
        for ($i = 0; $i < strlen($base64EncodedString); $i++) {
            if (empty($asciiRepresentation)) {
                $asciiRepresentation .= ord($base64EncodedString[$i]);
            } else {
                $asciiRepresentation .= $this->separator.ord($base64EncodedString[$i]);
            }
        }
        return $asciiRepresentation;
    }

    /**
     * converts ascii representation to character then base64 decodes it
     *
     * @return string
     */
    public function decode()
    {
        if (empty($this->cipherText)) {
            return false;
        }
        $characters = implode('', array_map(function ($element) {
            return chr($element);
        }, explode($this->separator, $this->cipherText)));
        return base64_decode($characters);
    }

    /**
     * Alphanumeric String having length in multiples of 3
     *
     * @return bool
     */
    public function plainTextValid() : bool
    {
        if (preg_match('/^(?:[a-zA-Z0-9]{3})*$/', $this->plainText)) {
            return true;
        }
        return false;
    }

}
