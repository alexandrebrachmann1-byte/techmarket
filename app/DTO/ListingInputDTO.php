<?php

declare(strict_types=1);

namespace App\DTO;

use Core\DTO;

final class ListingInputDTO extends DTO
{
    public string $title;
    public string $description;
    public float $price;
    public string $item_condition;
    public int $category_id;
}
