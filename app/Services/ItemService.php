<?php

namespace App\Services;

use App\DTO\ItemDTO;
use App\Helpers\ApiResponse;
use App\Models\Item;
use App\Services\Contracts\ItemServiceInterface;
use Illuminate\Support\Facades\Auth;

class ItemService implements ItemServiceInterface
{
    public function getAllItems()
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::error('User not found', null, 404);
        }
        $query = Item::query();

        if ($user->hasRole('dapur')) {
            $query->where('user_id', $user->id);
        }
        $items = $query->with('category')->orderBy('created_at', 'desc')->get();
        return (new ItemDTO($items))->toArray();
    }

    public function getItemByCategoryId($id) {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::error('User not found', null, 404); 
        }
        $query = Item::where('kategori_id', $id);
        if ($user->hasRole('dapur')) {
            $query->where('user_id', $user->id);
        }
        $items = $query->with('category')->orderBy('created_at', 'desc')->get();
        return (new ItemDTO($items))->toArray();
    }
    public function createItems(array $data) {}
    public function updateItem(array $data) {}
    public function deleteItem($id) {}
}
