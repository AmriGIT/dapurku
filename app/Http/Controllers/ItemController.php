<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Services\ItemService;
use Illuminate\Http\Request;
use Spatie\FlareClient\Api;

class ItemController extends Controller
{
    public function allItems(Request $request,ItemService $itemService)
    {
         $items = null;
        if($request->has('category')){
            $category = $request->query('category');
            $items = $itemService->getItemByCategoryId($category);
        }else{
            $items = $itemService->getAllItems();
        }   
        return ApiResponse::success('Items retrieved successfully', $items);
    }
}
