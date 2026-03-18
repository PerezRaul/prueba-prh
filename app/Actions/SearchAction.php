<?php

namespace App\Actions;

use App\Domain\Repositories\BookRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SearchAction
{
    // Similarity threshold (percentage) constant. If it is greater than 70%, it is a match.
    private const SIMILARITY_THRESHOLD = 70;

    public function __construct(
        private BookRepositoryInterface $repository
    ) {
    }

    public function execute(string $term): array
    {
        $allBooks       = $this->repository->getAll();
        $normalizedTerm = $this->normalizeString($term);

        // Get books by title
        $matchedBooks = $this->filterBooksByTitle($allBooks, $normalizedTerm);

        // Get authors by name
        $matchedAuthorsNames = $this->filterAuthorsByName($allBooks, $normalizedTerm);

        // Get the author's two latest books
        $authorsData = $this->filterTwoLatestBooksByAuthor($matchedAuthorsNames, $allBooks);

        return [
            'books'   => $matchedBooks,
            'authors' => $authorsData,
        ];
    }

    /*
     * Filter books by title
     */
    private function filterBooksByTitle(Collection $allBooks, string $normalizedTerm): Collection
    {
        return $allBooks->filter(function ($book) use ($normalizedTerm) {
            $title = $this->normalizeString($book['titulo'] ?? '');

            return $this->isMatch($title, $normalizedTerm);
        })->values();
    }

    /*
     * Filter authors by name
     */
    private function filterAuthorsByName(Collection $allBooks, string $normalizedTerm): Collection
    {
        return $allBooks->filter(function ($book) use ($normalizedTerm) {
            $author = $this->normalizeString($book['autor'] ?? '');

            return $this->isMatch($author, $normalizedTerm);
        })->pluck('autor')->unique();
    }

    /*
     * Filter the author's two latest books by desc date
     */
    private function filterTwoLatestBooksByAuthor(Collection $matchedAuthorsNames, Collection $allBooks): Collection
    {
        return $matchedAuthorsNames->map(function ($authorName) use ($allBooks) {
            $authorBooks = $allBooks->where('autor', $authorName)
                ->sortByDesc(function ($book) {
                    return Carbon::parse($book['fecha_nov'])->timestamp;
                })
                ->take(2)
                ->values();

            return [
                'name'       => $authorName,
                'last_books' => $authorBooks
            ];
        })->values();
    }

    /**
     * Check for partial exact match or acceptable similarity
     */
    private function isMatch(string $subject, string $term): bool
    {
        if (empty($subject) || empty($term)) {
            return false;
        }

        if (Str::contains($subject, $term)) {
            return true;
        }

        similar_text($subject, $term, $percent);

        return $percent >= self::SIMILARITY_THRESHOLD;
    }

    /**
     * Clean up the strings: lowercase letters and remove accents to avoid false negatives
     */
    private function normalizeString(string $text): string
    {
        return Str::slug($text, ' ');
    }
}
