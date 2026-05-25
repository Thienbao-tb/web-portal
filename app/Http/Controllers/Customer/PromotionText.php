<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionText extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 12);
        $page    = (int) $request->input('page', 1);
        $search  = $request->input('search', '');
        $status  = $request->input('status', '');
        $offset  = ($page - 1) * $perPage;

        $where  = ' WHERE 1=1 ';
        $params = [];

        if ($search !== '') {
            $where .= ' AND title LIKE :search ';
            $params[':search'] = '%' . $search . '%';
        }

        if ($status !== '') {
            $where .= ' AND status = :status ';
            $params[':status'] = (int) $status;
        }

        $countSql = "SELECT COUNT(*) as total FROM promotions" . $where;
        $total    = DB::selectOne($countSql, $params)->total;

        $sql = "SELECT id, title, thumbnail, content_html, start_date, end_date, status, created_at
                FROM promotions" . $where . "
                ORDER BY created_at DESC
                LIMIT " . (int) $perPage . " OFFSET " . (int) $offset;

        $promotions = DB::select($sql, $params);
        $totalPages = $perPage > 0 ? (int) ceil($total / $perPage) : 1;

        return view('customer.promotion_text.index', [
            'promotions' => $promotions,
            'pagination' => [
                'total'       => (int) $total,
                'per_page'    => $perPage,
                'page'        => $page,
                'total_pages' => $totalPages,
            ],
        ]);
    }

    public function show($id)
    {
        $sql = "SELECT * FROM promotions WHERE id = :id LIMIT 1";
        $promotion = DB::selectOne($sql, [':id' => $id]);

        if (!$promotion) {
            return redirect()->route('customer.promotion-text.index')->with('error', 'Không tìm thấy khuyến mãi.');
        }

        return view('customer.promotion_text.show', compact('promotion'));
    }
}
