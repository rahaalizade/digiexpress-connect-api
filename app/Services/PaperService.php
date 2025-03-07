<?php

namespace App\Services;

use App\Models\Operation;
use App\Models\Paper;
use Illuminate\Support\Facades\Validator;

class PaperService extends InternalService
{
    public function getPapersWithQuery($q = null, $category_id = null, $grouped = true)
    {
        $validator = Validator::make(
            ['q' => $q, 'category_id' => $category_id],
            ['q' => 'nullable|string|max:255', 'category_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Paper::query()->with('categories');

        if ($q) {
            $list->where(function ($query) use ($q) {
                $query->where("name", "ilike", "%" . $q . "%")
                    ->orWhere("about", "ilike", "%" . $q . "%");
            });
        }

        if ($category_id) {
            $categoryIds = is_array($category_id) ? $category_id : [$category_id];

            $list->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            });
        }
        $papers = $list->orderBy("priority", "ASC")->get();

        return $grouped ? $papers->groupBy(function ($paper) {
            return $paper->categories->pluck('name')->toArray();
        }) : $papers->toArray();
    }
    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }
        $paper = Paper::with('categories')->find($id);

        if (!$paper) {
            return null;
        }
        $categoryIds = $paper->categories->pluck('id');
        $similarPapers = Paper::with('categories')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            })
            ->where('id', '!=', $id)
            ->groupBy('papers.id')
            ->get();

        return [
            'paper' => $paper,
            'similar_papers' => $similarPapers
        ];
    }
}
