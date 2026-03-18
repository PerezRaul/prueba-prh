<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\BookRepositoryInterface;
use Illuminate\Support\Collection;
use RuntimeException;

class JsonBookRepository implements BookRepositoryInterface
{
    public function getAll(): Collection
    {
        // The dataset is located in the same directory as this service/repository
        $filePath = __DIR__ . '/dataset.json';

        if (!file_exists($filePath)) {
            throw new RuntimeException('The dataset.json file does not exist in the service directory.');
        }

        $jsonContent = file_get_contents($filePath);
        $data        = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Error parsing the JSON file: ' . json_last_error_msg());
        }

        return collect($data);
    }
}
