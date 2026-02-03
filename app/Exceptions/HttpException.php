<?php

namespace App\Exceptions;

use Exception;

class HttpException extends Exception
{
    protected $statusCode;
    protected $data;
    
    public function __construct($message, $statusCode = 400, $data = [])
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
        $this->data = $data;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }

    public function getData()
    {
        return $this->data;
    }
} 