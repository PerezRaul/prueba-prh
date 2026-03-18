<?php

namespace App\Http\Controllers;

use App\Actions\SearchAction;
use App\Http\Requests\SearchRequest;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function __construct(
        private SearchAction $searchAction
    ) {
    }

    public function search(SearchRequest $request): JsonResponse
    {
        $text = $request->validated('text');

        $results = $this->searchAction->execute($text);

        return response()->json($results, 200);
    }
}
