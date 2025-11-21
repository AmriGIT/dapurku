<?php

namespace App\Services\Contracts;

interface ItemServiceInterface
{
 public function getAllItems();
 public function getItemByCategoryId($id);
 public function createItems(array $data);
 public function updateItem(array $data);
 public function deleteItem($id);   
}