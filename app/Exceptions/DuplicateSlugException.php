<?php

namespace App\Exceptions;

use Exception;

class DuplicateSlugException extends Exception
{
    protected $message = 'A record with this slug already exists.';
    protected $code = 422;
    protected $slug;
    protected $field;
    
    public function __construct(string $slug = null, string $field = 'slug', string $message = null)
    {
        $this->slug = $slug;
        $this->field = $field;
        
        if ($message) {
            $this->message = $message;
        } elseif ($slug) {
            $this->message = "The {$field} '{$slug}' is already taken. Please use a different one.";
        }
        
        parent::__construct($this->message, $this->code);
    }
    
    public function getSlug(): ?string
    {
        return $this->slug;
    }
    
    public function getField(): string
    {
        return $this->field;
    }
    
    public function getErrors(): array
    {
        return [
            $this->field => [$this->message]
        ];
    }
}