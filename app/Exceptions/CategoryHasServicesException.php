<?php

namespace App\Exceptions;

use Exception;

class CategoryHasServicesException extends Exception
{
    public function __construct(string $categoryName)
    {
        parent::__construct("Cannot delete category '{$categoryName}' because it has associated services. Please reassign or delete the services first.");
    }
}