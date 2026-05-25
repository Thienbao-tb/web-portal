<?php

namespace App\Http\Controllers\API\PromotionText;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionTextController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page    = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search  = $request->input('search', '');
            $offset  = ($page - 1) * $perPage;

            $where  = " WHERE status = 1 ";
            $params = [];

            if ($search !== '') {
                $where .= " AND title LIKE :search ";
                $params[':search'] = '%' . $search . '%';
            }

            if ($request->has('is_show_home')) {
                $where .= " AND is_show_home = :is_show_home ";
                $params[':is_show_home'] = (int) $request->input('is_show_home');
            }

            $countSql = "SELECT COUNT(*) as total FROM promotions" . $where;
            $total    = DB::selectOne($countSql, $params)->total;

            $sql = "SELECT id, title, thumbnail, content_html, is_show_home, start_date, end_date, status, created_at
                    FROM promotions" . $where . "
                    ORDER BY created_at DESC
                    LIMIT " . (int) $perPage . " OFFSET " . (int) $offset;

            $promotions = DB::select($sql, $params);

            foreach ($promotions as &$promo) {
                $promo->thumbnail_url = $promo->thumbnail
                    ? asset($promo->thumbnail)
                    : null;
            }

            return response()->json([
                'success' => true,
                'data'    => $promotions,
                'pagination' => [
                    'total'        => (int) $total,
                    'per_page'     => $perPage,
                    'current_page' => $page,
                    'last_page'    => $perPage > 0 ? (int) ceil($total / $perPage) : 1,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy danh sách khuyến mãi.',
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $sql = "SELECT id, title, thumbnail, content_html, is_show_home, start_date, end_date, status, created_at
                    FROM promotions WHERE id = :id AND status = 1 LIMIT 1";
            $promotion = DB::selectOne($sql, [':id' => $id]);

            if (!$promotion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy khuyến mãi.',
                ], 404);
            }

            $promotion->thumbnail_url = $promotion->thumbnail
                ? asset($promotion->thumbnail)
                : null;

            return response()->json([
                'success' => true,
                'data'    => $promotion,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy chi tiết khuyến mãi.',
            ], 500);
        }
    }
}
