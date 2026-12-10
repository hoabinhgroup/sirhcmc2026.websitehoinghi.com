<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

class GalleryController extends Controller
{
    public function __invoke(string $day = '16'): View
    {
        $fileIds = file(resource_path("galleries/{$day}.txt"), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $perPage = 36;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $photos = new LengthAwarePaginator(
            array_slice($fileIds, ($page - 1) * $perPage, $perPage),
            count($fileIds),
            $perPage,
            $page,
            ['path' => route('galleries', ['day' => $day])],
        );

        abort_if($page > $photos->lastPage(), 404);

        return view('pages.galleries.index', compact('day', 'photos'));
    }
}
