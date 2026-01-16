<?php

namespace Paymongo\Exceptions;

class BaseException extends \Exception
{
    private $data;
    protected $errors;
    
    public function __construct($data)
    {
        $this->data = $data;
        $this->errors = isset($this->data['errors']) ? $this->data['errors'] : [];

        $message = "Paymongo Error: ";
        if(isset($this->errors[0]['detail'])) {
            $message .= $this->errors[0]['detail'];
        }

        parent::__construct($message);
    }

    public function getError()
    {
        $errors = [];

        foreach($this->errors as $error) {
            $errors[] = new \Paymongo\Error($error);
        }

        return $errors;
    }
}
