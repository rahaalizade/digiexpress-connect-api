<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Operation;
use App\Models\Team;
use Illuminate\Support\Facades\Validator;

class OperationService extends InternalService
{
    public function getOperationsWithQuery($q = null, $category_id = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'category_id' => $category_id],
            ['q' => 'nullable|string|max:255', 'category_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Operation::query();
        if ($q) {
            $list->where(function ($query) use ($q) {
                $query->where("title", "ilike", "%" . $q . "%")
                    ->orWhere("description", "ilike", "%" . $q . "%");
            });
        }
        if ($category_id) {
            $categoryIds = is_array($category_id) ? $category_id : [$category_id];

            $list->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            });
        }
        return $list->orderBy("priority", "ASC")->get();
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }
        $operation = Operation::with('categories')->find($id);

        if (!$operation) {
            return null;
        }
        $categoryIds = $operation->categories->pluck('id');
        $similarOperations = Operation::with('categories')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            })
            ->where('id', '!=', $id)
            ->groupBy('operations.id')
            ->get();

        return [
            'operation' => $operation,
            'similar_operations' => $similarOperations
        ];
    }
}
