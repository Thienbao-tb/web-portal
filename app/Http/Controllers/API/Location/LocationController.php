<?php

namespace App\Http\Controllers\API\Location;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
	public function getProvinces()
	{
		try {
			$sql = "SELECT * FROM diachi WHERE loai = :loai";
			$provinces = DB::select($sql, ['loai' => 1]);

			return response()->json([
				'success' => true,
				'data' => $provinces,
			]);
		} catch (\Throwable $e) {
			return response()->json([
				'success' => false,
				'message' => 'Loi khi lay danh sach tinh.',
			], 500);
		}
	}

	public function getWardsByParent(Request $request)
	{
		$parentId = $request->input('parent_id');

		if ($parentId === null || $parentId === '') {
			return response()->json([
				'success' => false,
				'message' => 'parent_id la bat buoc.',
			], 422);
		}

		try {
			$sql = "SELECT * FROM diachi WHERE parent_id = :parent_id";
			$wards = DB::select($sql, ['parent_id' => $parentId]);

			return response()->json([
				'success' => true,
				'data' => $wards,
			]);
		} catch (\Throwable $e) {
			return response()->json([
				'success' => false,
				'message' => 'Loi khi lay danh sach xa/phuong.',
			], 500);
		}
	}
}
