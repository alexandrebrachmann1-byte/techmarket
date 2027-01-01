<?php

declare(strict_types=1);

namespace App\DTO;

use Core\DTO;

final class AccountInputDTO extends DTO
{
    public string $username;
    public string $email;
}
