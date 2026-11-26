<?php

namespace App\Exceptions;

use Exception;

class CategoryHasMembersException extends Exception
{
    public function __construct(string $categoryName)
    {
        parent::__construct(
            "Cannot delete category '{$categoryName}' because it has associated team members. Please reassign or delete the team members first."
        );
    }
}