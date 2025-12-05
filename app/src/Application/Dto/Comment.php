<?php

declare(strict_types=1);

namespace App\Application\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

class Comment
{
    #[Groups(['comment:item'])]
    public ?int $id = null;

    public array $post = ['as', 'df'];

    #[Groups(['comment:item', 'comment:new'])]
    public string $content = 'content';

    #[Groups(['comment:item'])]
    public string $publishedAt = '10-10-1989';

    public function __construct(
        int $id,
    ) {
        $this->id = $id;
    }
}
